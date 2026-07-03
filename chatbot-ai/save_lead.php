<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$input = json_decode(file_get_contents('php://input'), true);
$user_name = $input['userName'] ?? '';
$user_phone = $input['userPhone'] ?? '';
$chat_history = $input['history'] ?? [];

if (empty($chat_history) || count($chat_history) < 2) {
    echo json_encode(['success' => false, 'error' => 'Insufficient history']);
    exit;
}

require_once dirname(__DIR__) . '/includes/secrets_store.php';
$api_key = get_secret('groq_api_key');

// Load Google Script URL from the central secrets store
$google_script_url = get_secret('google_apps_script_url');

// Detect if we are on localhost
$host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), PHP_URL_HOST);
$is_local = ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1' ||
             strpos($host, '192.168.') === 0 || strpos($host, '10.') === 0 ||
             strpos($host, '172.') === 0 || substr($host, -6) === '.local');

// Check environment capabilities
$has_curl = function_exists('curl_init');
$has_https = in_array('https', stream_get_wrappers());

if (!$has_curl && !$has_https) {
    if ($is_local) {
        // Safe to use frontend fallback on localhost
        echo json_encode([
            'success' => true,
            'fallback_required' => true,
            'api_key' => $api_key,
            'google_script_url' => $google_script_url
        ]);
    } else {
        error_log("Digisoft Lead Saver Error: PHP environment lacks curl and https wrapper support in production.");
        echo json_encode(['success' => false, 'error' => 'Server capabilities missing']);
    }
    exit;
}

// Format conversation history for LLM analysis
$history_text = '';
foreach ($chat_history as $msg) {
    $sender = ($msg['sender'] === 'user') ? 'User' : 'Assistant';
    $text = $msg['text'] ?? '';
    $history_text .= "$sender: $text\n";
}

$prompt = "You are a professional sales lead analyst. Analyze the following conversation between a User and our AI assistant.
Extract and output ONLY a JSON object containing the following keys (do not output any other text, markdown blocks, or explanation):
{
  \"topic_of_interest\": \"Extract the specific product or service the user was interested in (e.g. TallyPrime licensing, Tally on Cloud, TSS renewal, Support, AMC, Custom API Integration, or General Inquiry)\",
  \"summary\": \"A very concise summary of the conversation, max 2 sentences\",
  \"lead_score\": <an integer between 0 and 100 based on purchase intent, engagement level, and business fit>,
  \"classification\": \"Hot\" (high intent, shared contact info and asks for pricing/buying), \"Warm\" (moderate intent, asks questions about products/features), or \"Cold\" (low intent, greeting only or irrelevant questions)
}

CONVERSATION:
$history_text";

$payload = [
    'model' => 'llama-3.1-8b-instant',
    'messages' => [
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.1,
    'max_tokens' => 200
];

$json_payload = json_encode($payload);
$headers = [
    'Authorization: Bearer ' . $api_key,
    'Content-Type: application/json'
];

$response = false;
if ($has_curl) {
    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $json_payload,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
} else {
    @ini_set('allow_url_fopen', 1);
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $headers),
            'content' => $json_payload,
            'ignore_errors' => true
        ],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
    ];
    $context = stream_context_create($options);
    $response = @file_get_contents('https://api.groq.com/openai/v1/chat/completions', false, $context);
}

$lead_details = [
    'topic_of_interest' => 'General Inquiry',
    'summary' => 'Conversation analyzed.',
    'lead_score' => 50,
    'classification' => 'Warm'
];

if ($response) {
    $data = json_decode($response, true);
    $reply = $data['choices'][0]['message']['content'] ?? '';
    if (preg_match('/\{.*\}/s', $reply, $matches)) {
        $extracted = json_decode($matches[0], true);
        if ($extracted) {
            $lead_details = array_merge($lead_details, $extracted);
        }
    }
}

// Prepare sheet data
$post_to_sheet = [
    'timestamp' => date('Y-m-d H:i:s'),
    'userName' => $user_name,
    'userPhone' => $user_phone,
    'topic' => $lead_details['topic_of_interest'] ?? 'General Inquiry',
    'summary' => $lead_details['summary'] ?? '',
    'score' => $lead_details['lead_score'] ?? 50,
    'classification' => $lead_details['classification'] ?? 'Warm'
];

$sent_to_sheet = false;
$sheet_error = '';

if (!empty($google_script_url) && filter_var($google_script_url, FILTER_VALIDATE_URL) && strpos($google_script_url, 'YOUR_GOOGLE_APPS_SCRIPT_') === false) {
    $sheet_json = json_encode($post_to_sheet);
    if ($has_curl) {
        $ch = curl_init($google_script_url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $sheet_json,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true
        ]);
        $sheet_res = curl_exec($ch);
        if ($sheet_res === false) {
            $sheet_error = curl_error($ch);
        } else {
            $sent_to_sheet = true;
        }
        curl_close($ch);
    } else {
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\n",
                'content' => $sheet_json,
                'ignore_errors' => true
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
        ];
        $context = stream_context_create($options);
        $sheet_res = @file_get_contents($google_script_url, false, $context);
        if ($sheet_res === false) {
            $err = error_get_last();
            $sheet_error = $err['message'] ?? 'file_get_contents error';
        } else {
            $sent_to_sheet = true;
        }
    }
} else {
    $sheet_error = 'Google Sheet URL not configured';
}

echo json_encode([
    'success' => $sent_to_sheet,
    'fallback_required' => false,
    'error' => $is_local ? $sheet_error : null
]);
