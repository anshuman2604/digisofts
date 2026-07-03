<?php
/**
 * Digisoft Services - Google Reviews Auto-Fetcher & AI Filter
 * Shared-hosting compatible (Pure PHP)
 */

require_once __DIR__ . '/secrets_store.php';

function get_google_reviews() {
    $variables_dir = dirname(__DIR__) . '/variables/';
    $cache_file = $variables_dir . 'reviews.json';
    $cache_lifetime = 86400; // 24 hours in seconds

    // 1. If cache exists and is fresh, read and return it
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_lifetime)) {
        $data = json_decode(file_get_contents($cache_file), true);
        if (!empty($data)) {
            return $data;
        }
    }

    // 2. Cache is expired or missing. Attempt to fetch.
    $reviews = fetch_and_filter_reviews();

    if (!empty($reviews)) {
        // If we have fewer than 3 reviews, pad it with default curated reviews to ensure 3 are displayed
        if (count($reviews) < 3) {
            $default_reviews = [
                [
                    "author_name" => "Kashish Dua",
                    "author_initial" => "K",
                    "company" => "Dua Packaging Industries",
                    "rating" => 5,
                    "text" => "Excellent customer service, the entire team is quite humble and always ready to provide support services. They even scheduled a detailed training session for us to get the basics of Tally right. Highly recommended.",
                    "relative_time" => "Recent"
                ],
                [
                    "author_name" => "Basant Kumar J",
                    "author_initial" => "B",
                    "company" => "Usha Breco Ltd",
                    "rating" => 5,
                    "text" => "The transition to a paperless system with customized Tally and cloud integration significantly boosted efficiency, cut costs, and enhanced collaboration across all our branches.",
                    "relative_time" => "Recent"
                ],
                [
                    "author_name" => "CA Arpit Aggarwal",
                    "author_initial" => "A",
                    "company" => "SDS Life Sciences Pvt. Ltd",
                    "rating" => 5,
                    "text" => "Their tailored Tally solution elevated our operations, enhancing efficiency and collaboration, ensuring success in the complex pharmaceutical sector.",
                    "relative_time" => "Recent"
                ]
            ];
            
            foreach ($default_reviews as $def) {
                if (count($reviews) >= 3) break;
                
                $exists = false;
                foreach ($reviews as $rev) {
                    if ($rev['author_name'] === $def['author_name']) {
                        $exists = true;
                        break;
                    }
                }
                if (!$exists) {
                    $reviews[] = $def;
                }
            }
        }

        // Save to cache
        file_put_contents($cache_file, json_encode($reviews, JSON_PRETTY_PRINT));
        return $reviews;
    }

    // 3. Fallback: If fetch failed and cache doesn't exist, generate default curated reviews
    if (file_exists($cache_file)) {
        $existing = json_decode(file_get_contents($cache_file), true);
        if (!empty($existing)) {
            // Keep using the expired cache rather than breaking the UI
            touch($cache_file); // Update timestamp so we don't retry on every page load
            return $existing;
        }
    }

    // Create default curated reviews if absolutely nothing exists
    $default_reviews = [
        [
            "author_name" => "Kashish Dua",
            "author_initial" => "K",
            "company" => "Dua Packaging Industries",
            "rating" => 5,
            "text" => "Excellent customer service, the entire team is quite humble and always ready to provide support services. They even scheduled a detailed training session for us to get the basics of Tally right. Highly recommended.",
            "relative_time" => "Recent"
        ],
        [
            "author_name" => "Basant Kumar J",
            "author_initial" => "B",
            "company" => "Usha Breco Ltd",
            "rating" => 5,
            "text" => "The transition to a paperless system with customized Tally and cloud integration significantly boosted efficiency, cut costs, and enhanced collaboration across all our branches.",
            "relative_time" => "Recent"
        ],
        [
            "author_name" => "CA Arpit Aggarwal",
            "author_initial" => "A",
            "company" => "SDS Life Sciences Pvt. Ltd",
            "rating" => 5,
            "text" => "Their tailored Tally solution elevated our operations, enhancing efficiency and collaboration, ensuring success in the complex pharmaceutical sector.",
            "relative_time" => "Recent"
        ]
    ];

    file_put_contents($cache_file, json_encode($default_reviews, JSON_PRETTY_PRINT));
    return $default_reviews;
}

/**
 * Perform a GET request securely on different environments
 */
function reviews_http_get($url) {
    // 1. Try native cURL if available
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $res = curl_exec($ch);
        curl_close($ch);
        if ($res !== false) return $res;
    }

    // 2. Try Windows native curl.exe shell command (for local development fallback)
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $cmd = 'curl.exe -s -L "' . $url . '"';
        $res = shell_exec($cmd);
        if (!empty($res)) return $res;
    }

    // 3. Try file_get_contents with stream context
    if (ini_get('allow_url_fopen')) {
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
            'http' => [
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
            ]
        ]);
        $res = @file_get_contents($url, false, $context);
        if ($res !== false) return $res;
    }

    return null;
}

/**
 * Perform a POST request securely on different environments
 */
function reviews_http_post($url, $payload, $headers) {
    // 1. Try native cURL if available
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $res = curl_exec($ch);
        curl_close($ch);
        if ($res !== false) return $res;
    }

    // 2. Try Windows native curl.exe shell command (local development fallback)
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $temp_payload_file = tempnam(sys_get_temp_dir(), 'groq');
        file_put_contents($temp_payload_file, json_encode($payload));
        
        $header_args = '';
        foreach ($headers as $h) {
            $header_args .= ' -H "' . addslashes($h) . '"';
        }
        
        $cmd = 'curl.exe -s -L -X POST' . $header_args . ' -d "@' . $temp_payload_file . '" "' . $url . '"';
        $res = shell_exec($cmd);
        @unlink($temp_payload_file);
        if (!empty($res)) return $res;
    }

    // 3. Try file_get_contents with HTTP POST stream context
    if (ini_get('allow_url_fopen')) {
        $flat_headers = implode("\r\n", $headers) . "\r\n";
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
            'http' => [
                'method' => 'POST',
                'header' => $flat_headers,
                'content' => json_encode($payload),
                'timeout' => 20
            ]
        ]);
        $res = @file_get_contents($url, false, $context);
        if ($res !== false) return $res;
    }

    return null;
}

function fetch_and_filter_reviews() {
    // SerpApi key now comes from the central secrets store.
    $serpapi_key = get_secret('serpapi_key');

    // The (non-secret) reviews lock flag still lives in the JSON config.
    $config_file = dirname(__DIR__) . '/variables/google_reviews_config.json';
    $reviews_locked = false;
    if (file_exists($config_file)) {
        $config = json_decode(file_get_contents($config_file), true);
        $reviews_locked = isset($config['reviews_locked']) ? (bool)$config['reviews_locked'] : false;
    }

    if ($reviews_locked) {
        return null;
    }

    // If no API key is set, we bypass external fetching and return null (which triggers fallback)
    if (empty($serpapi_key)) {
        return null;
    }

    // Digisoft Services location data on Google Maps
    $data_id = "0x390ce5353863a013:0x25b187f90c263c2a";
    $url = "https://serpapi.com/search.json?engine=google_maps_reviews&data_id=" . urlencode($data_id) . "&api_key=" . urlencode($serpapi_key);

    $response = reviews_http_get($url);
    if (empty($response)) {
        return null;
    }

    $result = json_decode($response, true);
    $raw_reviews = $result['reviews'] ?? [];

    if (empty($raw_reviews)) {
        return null;
    }

    $result = json_decode($response, true);
    $raw_reviews = $result['reviews'] ?? [];

    if (empty($raw_reviews)) {
        return null;
    }

    // Process reviews with Groq AI
    return analyze_reviews_with_ai($raw_reviews);
}

function analyze_reviews_with_ai($raw_reviews) {
    // Load Groq API Key from the central secrets store
    $groq_api_key = get_secret('groq_api_key');

    // Simplify the reviews payload to conserve tokens
    $simplified_reviews = [];
    foreach ($raw_reviews as $r) {
        $simplified_reviews[] = [
            'author' => $r['user']['name'] ?? 'Anonymous',
            'rating' => $r['rating'] ?? 5,
            'text' => $r['snippet'] ?? $r['text'] ?? '',
            'date' => $r['date'] ?? 'Recent'
        ];
    }

    $system_prompt = "You are a professional marketing editor. Analyze the provided list of Google reviews for a B2B business software partner.
Filter and return ONLY the reviews that:
1. Have a rating of 4 or 5 stars.
2. Have detailed, helpful, and meaningful content explaining what they like (avoid very short ones like 'Nice services', 'Great', or 'Good').
3. Are professional and polite.
4. Do NOT contain specific employee or individual person names in the review text (e.g., if a review mentions 'Anurag' or 'Gautam', generalize it to 'the support team', 'the executive', 'the engineer', or rephrase the sentence to remove individual names while keeping the professional context).

Format each review as a JSON object inside a JSON array. Each object must have these exact keys:
- 'author_name': The full name of the reviewer.
- 'author_initial': The first character of their name (for avatar icon).
- 'company': The company name if mentioned in their review (or 'Verified Client' if not mentioned).
- 'rating': Numeric rating (4 or 5).
- 'text': The review content. Clean up Hinglish or minor grammar if necessary to make it highly professional, but preserve the core meaning.
- 'relative_time': The date description (e.g. '2 weeks ago', 'Recent').

Return ONLY the valid JSON array (wrapped inside ```json ... ``` or directly as raw JSON output). Do not output any introductory or concluding text.";

    $payload = [
        'model' => 'llama-3.1-8b-instant',
        'messages' => [
            ['role' => 'system', 'content' => $system_prompt],
            ['role' => 'user', 'content' => json_encode($simplified_reviews)]
        ],
        'temperature' => 0.2,
        'max_tokens' => 1000
    ];

    $url = "https://api.groq.com/openai/v1/chat/completions";
    $headers = [
        "Authorization: Bearer " . $groq_api_key,
        "Content-Type: application/json"
    ];

    $response = reviews_http_post($url, $payload, $headers);
    if (empty($response)) {
        return null;
    }

    $res_data = json_decode($response, true);
    $reply = $res_data['choices'][0]['message']['content'] ?? '';

    // Extract JSON block from reply if wrapped in markdown
    if (preg_match('/```json\s*(.*?)\s*```/s', $reply, $matches)) {
        $reply = $matches[1];
    }

    $final_reviews = json_decode(trim($reply), true);

    if (!is_array($final_reviews) || empty($final_reviews)) {
        return null;
    }

    // Return maximum 3 reviews to fit the homepage design column layout
    return array_slice($final_reviews, 0, 3);
}
