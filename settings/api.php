<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
session_start();
error_reporting(0);
ini_set('display_errors', 0);
date_default_timezone_set('Asia/Kolkata');
header('Content-Type: application/json');

if (!isset($_SESSION['settings_auth']) || $_SESSION['settings_auth'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please re-login.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_csrf = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['settings_csrf']) || !hash_equals($_SESSION['settings_csrf'], $client_csrf)) {
        echo json_encode(['status' => 'error', 'message' => 'CSRF token validation failed.']);
        exit;
    }

    $action = $_POST['action'] ?? '';
    $variables_dir = dirname(__DIR__) . '/variables/';

    require_once dirname(__DIR__) . '/includes/secrets_store.php';

    if ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $hash = get_secret('settings_password_hash');

        if (!$hash || !password_verify($current, $hash)) {
            echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect.']);
            exit;
        }
        if (strlen($new_pass) < 6) {
            echo json_encode(['status' => 'error', 'message' => 'New password must be at least 6 characters long.']);
            exit;
        }
        if (save_secrets(['settings_password_hash' => password_hash($new_pass, PASSWORD_DEFAULT)])) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Could not save the new password.']);
        }
        exit;
    }

    if ($action === 'save_contact') {
        $contact_file = $variables_dir . 'contact.json';
        $data = [
            "phone" => $_POST['phone'] ?? '',
            "phone_link" => $_POST['phone_link'] ?? '',
            "email" => $_POST['email'] ?? '',
            "whatsapp" => $_POST['whatsapp'] ?? '',
            "address" => [
                "street" => $_POST['street'] ?? '',
                "locality" => $_POST['locality'] ?? '',
                "postal_code" => $_POST['postal_code'] ?? '',
                "country" => $_POST['country'] ?? 'IN',
                "latitude" => floatval($_POST['latitude'] ?? 0),
                "longitude" => floatval($_POST['longitude'] ?? 0)
            ],
            "socials" => [
                "facebook" => $_POST['facebook'] ?? '',
                "linkedin" => $_POST['linkedin'] ?? '',
                "instagram" => $_POST['instagram'] ?? '',
                "youtube" => $_POST['youtube'] ?? ''
            ]
        ];

        if (file_put_contents($contact_file, json_encode($data, JSON_PRETTY_PRINT))) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write contact.json']);
        }
        exit;
    }

    if ($action === 'save_experience') {
        $experience_file = $variables_dir . 'experience.json';
        $data = [
            "start_year" => intval($_POST['start_year'] ?? 2010),
            "installations" => $_POST['installations'] ?? '2000+',
            "tally_rating" => $_POST['tally_rating'] ?? 'Tally 3-Star',
            "google_rating" => $_POST['google_rating'] ?? '4.9',
            "tally_link" => $_POST['tally_link'] ?? '',
            "google_link" => $_POST['google_link'] ?? ''
        ];

        if (file_put_contents($experience_file, json_encode($data, JSON_PRETTY_PRINT))) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write experience.json']);
        }
        exit;
    }

    if ($action === 'save_credentials') {
        $reviews_config_file = $variables_dir . 'google_reviews_config.json';

        // API keys / secret URL are stored in the central gitignored secrets file.
        $secrets_ok = save_secrets([
            'google_apps_script_url' => $_POST['google_apps_script_url'] ?? '',
            'serpapi_key'            => $_POST['serpapi_key'] ?? ''
        ]);

        // The (non-secret) reviews lock flag stays in the JSON config file.
        $reviews_locked = false;
        if (file_exists($reviews_config_file)) {
            $config = json_decode(file_get_contents($reviews_config_file), true);
            $reviews_locked = isset($config['reviews_locked']) ? (bool)$config['reviews_locked'] : false;
        }
        file_put_contents($reviews_config_file, json_encode(["reviews_locked" => $reviews_locked], JSON_PRETTY_PRINT));

        if ($secrets_ok) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write credentials.']);
        }
        exit;
    }

    if ($action === 'save_reviews') {
        $reviews_file = $variables_dir . 'reviews.json';
        $reviews_config_file = $variables_dir . 'google_reviews_config.json';

        // Save reviews locked state (the SerpApi key now lives in the secrets file).
        $reviews_locked = isset($_POST['reviews_locked']) && $_POST['reviews_locked'] === '1';
        file_put_contents($reviews_config_file, json_encode(["reviews_locked" => $reviews_locked], JSON_PRETTY_PRINT));

        // If reviews are unlocked (unticked), delete the reviews.json cache file 
        // to force an immediate Google Reviews fetch on next homepage load.
        if (!$reviews_locked && file_exists($reviews_file)) {
            @unlink($reviews_file);
        }

        $reviews = [];
        for ($i = 0; $i < 3; $i++) {
            $author = $_POST["author_$i"] ?? '';
            $company = $_POST["company_$i"] ?? 'Verified Client';
            $rating = intval($_POST["rating_$i"] ?? 5);
            $text = $_POST["text_$i"] ?? '';
            $relative_time = $_POST["relative_time_$i"] ?? 'Recent';
            
            $initial = !empty($author) ? mb_substr($author, 0, 1, 'UTF-8') : 'C';

            $reviews[] = [
                "author_name" => $author,
                "author_initial" => $initial,
                "company" => $company,
                "rating" => $rating,
                "text" => $text,
                "relative_time" => $relative_time
            ];
        }

        if (file_put_contents($reviews_file, json_encode($reviews, JSON_PRETTY_PRINT))) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write reviews.json']);
        }
        exit;
    }

    if ($action === 'save_pricing') {
        $pricing_file = $variables_dir . 'pricing.json';
        $data = [
            "silver" => [
                "1_month" => $_POST['silver_1m'] ?? '',
                "3_month" => $_POST['silver_3m'] ?? '',
                "12_month" => $_POST['silver_12m'] ?? '',
                "lifetime" => $_POST['silver_lt'] ?? ''
            ],
            "gold" => [
                "1_month" => $_POST['gold_1m'] ?? '',
                "3_month" => $_POST['gold_3m'] ?? '',
                "12_month" => $_POST['gold_12m'] ?? '',
                "lifetime" => $_POST['gold_lt'] ?? ''
            ],
            "server" => [
                "lifetime" => $_POST['server_lt'] ?? ''
            ],
            "tss_1year" => [
                "silver" => $_POST['tss_1y_silver'] ?? '',
                "auditor" => $_POST['tss_1y_auditor'] ?? '',
                "gold" => $_POST['tss_1y_gold'] ?? ''
            ],
            "tss_2year" => [
                "silver" => $_POST['tss_2y_silver'] ?? '',
                "auditor" => $_POST['tss_2y_auditor'] ?? '',
                "gold" => $_POST['tss_2y_gold'] ?? ''
            ]
        ];

        if (file_put_contents($pricing_file, json_encode($data, JSON_PRETTY_PRINT))) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write pricing.json']);
        }
        exit;
    }

    if ($action === 'clear_cache') {
        $type = $_POST['type'] ?? '';
        if ($type === 'reviews') {
            $file = $variables_dir . 'reviews.json';
        } elseif ($type === 'updates') {
            $file = $variables_dir . 'tally-updates.json';
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid cache type']);
            exit;
        }

        if (!file_exists($file)) {
            echo json_encode(['status' => 'success', 'message' => 'Cache already empty']);
            exit;
        }

        if (unlink($file)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete cache file.']);
        }
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid Action Protocol']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
}
?>
