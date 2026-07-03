<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
session_start();
error_reporting(0);
ini_set('display_errors', 0);
date_default_timezone_set('Asia/Kolkata');
header('Content-Type: application/json');

if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please re-login.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_csrf = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $client_csrf)) {
        echo json_encode(['status' => 'error', 'message' => 'CSRF token validation failed.']);
        exit;
    }
}

$json_file = dirname(__DIR__) . '/forms/leads.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? '';

    if ($action === 'change_password') {
        require_once dirname(__DIR__) . '/includes/secrets_store.php';
        $current = $_POST['current_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $hash = get_secret('admin_password_hash');

        if (!$hash || !password_verify($current, $hash)) {
            echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect.']);
            exit;
        }
        if (strlen($new_pass) < 6) {
            echo json_encode(['status' => 'error', 'message' => 'New password must be at least 6 characters long.']);
            exit;
        }
        if (save_secrets(['admin_password_hash' => password_hash($new_pass, PASSWORD_DEFAULT)])) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Could not save the new password.']);
        }
        exit;
    }

    if (!$action || !$id) {
        echo json_encode(['status' => 'error', 'message' => 'Missing ID or Action parameter']);
        exit;
    }

    if (!file_exists($json_file)) {
        echo json_encode(['status' => 'error', 'message' => 'Data file not found on server']);
        exit;
    }

    if (!is_writable($json_file)) {
        echo json_encode(['status' => 'error', 'message' => 'Server permission error: File not writable']);
        exit;
    }

    $leads = json_decode(file_get_contents($json_file), true) ?: [];
    $updated = false;

    if ($action === 'update_status') {
        $new_status = $_POST['status'] ?? 'New';
        foreach ($leads as &$lead) {
            $lead_id = ($lead['timestamp'] ?? '') . ($lead['email'] ?? '');
            if ($lead_id === $id) {
                $lead['status'] = $new_status;
                $updated = true;
                break;
            }
        }
    } elseif ($action === 'delete') {
        $original_count = count($leads);
        $leads = array_values(array_filter($leads, function($l) use ($id) {
            $lead_id = ($l['timestamp'] ?? '') . ($l['email'] ?? '');
            return $lead_id !== $id;
        }));
        if (count($leads) !== $original_count) {
            $updated = true;
        }
    }

    if ($updated) {
        if (file_put_contents($json_file, json_encode($leads, JSON_PRETTY_PRINT))) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Storage Write Failure']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Entry ID not found in vault']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Protocol']);
}
?>