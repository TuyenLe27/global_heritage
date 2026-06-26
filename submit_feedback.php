<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_log("Invalid access to submit_feedback.php: method=" . $_SERVER['REQUEST_METHOD']);
    echo json_encode(['success' => false, 'error' => 5]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
$rating = (int)($_POST['rating'] ?? 0);
$monument_id = isset($_POST['monument_id']) ? (int)$_POST['monument_id'] : null;

if (empty($name) || empty($email) || empty($message) || $rating < 1 || $rating > 5) {
    error_log("Invalid input: name=$name, email=$email, message=$message, rating=$rating, monument_id=$monument_id");
    echo json_encode(['success' => false, 'error' => 2]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/', $email)) {
    error_log("Invalid email format or domain: email=$email");
    echo json_encode(['success' => false, 'error' => 2]);
    exit;
}

if (strlen($name) > 100 || strlen($email) > 100 || strlen($message) > 1000) {
    error_log("Input exceeds length limit: name=$name, email=$email, message_length=" . strlen($message));
    echo json_encode(['success' => false, 'error' => 2]);
    exit;
}

if ($monument_id !== null) {
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM monuments WHERE monument_id = ? AND is_active = 1");
    $stmt->bind_param('i', $monument_id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
    if ($count == 0) {
        error_log("Invalid monument_id: $monument_id");
        echo json_encode(['success' => false, 'error' => 2]);
        exit;
    }
}

if ($mysqli->connect_error) {
    error_log("Database connection failed: " . $mysqli->connect_error);
    echo json_encode(['success' => false, 'error' => 3]);
    exit;
}

try {
    $stmt = $mysqli->prepare("INSERT INTO feedbacks (monument_id, name, email, message, rating, status, created_at) VALUES (?, ?, ?, ?, ?, 'approved', NOW())");
    if (!$stmt) {
        error_log("Prepare failed: " . $mysqli->error);
        echo json_encode(['success' => false, 'error' => 4]);
        exit;
    }

    $stmt->bind_param('isssi', $monument_id, $name, $email, $message, $rating);
    if ($stmt->execute()) {
        error_log("Feedback submitted successfully: name=$name, email=$email, rating=$rating, monument_id=$monument_id");
        echo json_encode(['success' => true]);
    } else {
        error_log("Execute failed: " . $stmt->error);
        echo json_encode(['success' => false, 'error' => 1]);
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Exception in submit_feedback.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 3]);
} finally {
    $mysqli->close();
    exit;
}
?>