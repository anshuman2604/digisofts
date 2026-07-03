<?php
/**
 * TallyPrime Release Notes Fetcher & Cache Manager
 * Resolves local file-based caching without cron jobs (Option B trigger)
 */

define('TALLY_CACHE_FILE', dirname(__DIR__) . '/variables/tally-updates.json');
define('TALLY_CACHE_TIME', 86400); // 24 hours in seconds

/**
 * Helper function to perform HTTP request
 */
function tally_http_get($url) {
    $html = '';
    
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        // Run PowerShell Invoke-WebRequest to fetch securely on Windows local environment
        $cmd = '[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; (Invoke-WebRequest -Uri "' . $url . '" -UseBasicParsing).Content';
        $html = shell_exec("powershell -NoProfile -Command " . escapeshellarg($cmd));
    }
    
    // Fallback if Windows shell_exec fails or on Linux server
    if (empty($html)) {
        if (in_array('curl', get_loaded_extensions())) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
            $html = curl_exec($ch);
            curl_close($ch);
        } elseif (ini_get('allow_url_fopen')) {
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
                'http' => [
                    'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
                ]
            ]);
            $html = @file_get_contents($url, false, $context);
        }
    }
    
    return $html;
}

function fetch_tally_release_notes() {
    $homepage_url = 'https://help.tallysolutions.com/';
    $homepage_html = tally_http_get($homepage_url);

    // Dev/Test Fallback: If homepage fetch fails locally, use a mock URL or fallback to the known 7.0 release notes
    $target_release_url = 'https://help.tallysolutions.com/release-notes-tallyprime-7-0/'; 
    
    if (!empty($homepage_html)) {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($homepage_html);
        libxml_clear_errors();
        $xpath = new DOMXPath($dom);
        
        // Scan homepage links to find the latest release notes page dynamically
        $links = $xpath->query('//a');
        $found_urls = [];
        
        foreach ($links as $link) {
            $href = $link->getAttribute('href');
            // Look for patterns like: /release-notes-tallyprime-7-0/ or /release-notes-tallyprime-7-1/
            if (strpos($href, 'release-notes-tallyprime-') !== false) {
                // Strip anchor hashes or queries if any
                $parsed = parse_url($href);
                $clean_url = $parsed['scheme'] . '://' . $parsed['host'] . $parsed['path'];
                $found_urls[] = $clean_url;
            }
        }
        
        // Select the latest release notes page (first matching link or highest sorted link)
        if (!empty($found_urls)) {
            // Unique and reverse sort (so 7.1 comes before 7.0)
            $found_urls = array_unique($found_urls);
            rsort($found_urls);
            $target_release_url = $found_urls[0];
        }
    }

    // Now fetch the actual release notes page content
    $html = tally_http_get($target_release_url);

    // Dev/Test Fallback: If HTTP requests fail locally, read the previously saved offline file
    if (empty($html) && file_exists(__DIR__ . '/../tally_raw.html')) {
        $html = file_get_contents(__DIR__ . '/../tally_raw.html');
        $target_release_url = 'https://help.tallysolutions.com/release-notes-tallyprime-7-0/';
    }

    if (empty($html)) {
        return false;
    }

    // Parse the Release Notes page
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML($html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);
    
    // Extract version header title if possible to display dynamically
    $title_tag = $xpath->query('//title');
    $version_label = 'TallyPrime Latest Release';
    if ($title_tag->length > 0) {
        $title_text = $title_tag->item(0)->nodeValue;
        // e.g. "Release Notes for TallyPrime and TallyPrime Edit Log Release 7.0 | TallyHelp"
        if (preg_match('/Release\s+[0-9\.]+/i', $title_text, $matches)) {
            $version_label = 'TallyPrime ' . $matches[0];
        }
    }
    
    $features = [];
    $headings = $xpath->query('//h4');
    
    foreach ($headings as $h4) {
        $title = trim($h4->nodeValue);
        if (empty($title) || strlen($title) < 5 || $title === "WELCOME!") continue;
        
        // Parent 2 is the text block container (vc_cta3-content)
        $p1 = $h4->parentNode;
        $p2 = $p1 ? $p1->parentNode : null;
        
        $description = '';
        if ($p2 && strpos($p2->getAttribute('class'), 'vc_cta3-content') !== false) {
            $paragraphs = $xpath->query('.//p', $p2);
            $desc_parts = [];
            foreach ($paragraphs as $p) {
                $p_val = trim($p->nodeValue);
                if (!empty($p_val) && strpos($p_val, 'Watch') === false) {
                    $desc_parts[] = $p_val;
                }
            }
            $description = implode("\n\n", array_slice($desc_parts, 0, 3));
        }
        
        // Get parent row element (8 levels up) to look for the illustration column's image
        $p8 = $h4;
        for ($i = 0; $i < 8; $i++) {
            if ($p8) $p8 = $p8->parentNode;
        }
        
        $image_url = '';
        if ($p8) {
            $row = $p8->parentNode;
            if ($row) {
                $imgs = $xpath->query('.//img', $row);
                foreach ($imgs as $img) {
                    $src = $img->getAttribute('src');
                    if ($src && strpos($src, 'wp-content/uploads') !== false && strpos($src, 'video-button') === false) {
                        $image_url = $src;
                        break;
                    }
                }
            }
        }
        
        if (!empty($description)) {
            $features[] = [
                'title' => $title,
                'description' => $description,
                'image' => $image_url
            ];
        }
    }
    
    // Filter unique features
    $unique_features = [];
    $titles_seen = [];
    foreach ($features as $f) {
        if (!in_array($f['title'], $titles_seen) && strlen($f['title']) < 100) {
            $titles_seen[] = $f['title'];
            $unique_features[] = $f;
        }
    }

    if (empty($unique_features)) {
        return false;
    }

    $data = [
        'last_updated' => time(),
        'version' => $version_label,
        'source_url' => $target_release_url,
        'features' => $unique_features
    ];

    file_put_contents(TALLY_CACHE_FILE, json_encode($data, JSON_PRETTY_PRINT));
    return $data;
}

function get_tally_updates() {
    if (file_exists(TALLY_CACHE_FILE)) {
        $data = json_decode(file_get_contents(TALLY_CACHE_FILE), true);
        if ($data && (time() - $data['last_updated'] < TALLY_CACHE_TIME)) {
            return $data;
        }
    }
    
    // File doesn't exist or is expired - fetch fresh data (Option B: Trigger on load)
    $fresh_data = fetch_tally_release_notes();
    if ($fresh_data) {
        return $fresh_data;
    }
    
    // Fallback to stale cache if fetch fails
    if (file_exists(TALLY_CACHE_FILE)) {
        return json_decode(file_get_contents(TALLY_CACHE_FILE), true);
    }
    
    return null;
}
