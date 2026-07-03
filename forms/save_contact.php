<?php
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'timestamp' => date('Y-m-d H:i:s'),
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'email' => $_POST['email'] ?? '',
        'company' => $_POST['company'] ?? '',
        'service' => $_POST['service'] ?? '',
        'is_tally_user' => $_POST['is_tally_user'] ?? 'No',
        'message' => $_POST['message'] ?? ''
    ];

    if (empty($data['first_name']) || empty($data['phone']) || empty($data['email'])) {
        echo json_encode(['status' => 'error', 'message' => 'Required fields missing']);
        exit;
    }

    $file_path = __DIR__ . '/leads.json';

    $existing_data = [];
    if (file_exists($file_path)) {
        $json_content = file_get_contents($file_path);
        $existing_data = json_decode($json_content, true) ?: [];
    }

    $existing_data[] = $data;

    if (file_put_contents($file_path, json_encode($existing_data, JSON_PRETTY_PRINT))) {
        echo json_encode(['status' => 'success']);
    } else {
        $last_error = error_get_last();
        echo json_encode([
            'status' => 'error', 
            'message' => 'Failed to save data',
            'debug_path' => $file_path,
            'php_error' => $last_error ? $last_error['message'] : 'No PHP error caught'
        ]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>

