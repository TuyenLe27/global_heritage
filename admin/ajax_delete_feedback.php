<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$feedback_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($feedback_id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM feedbacks WHERE feedback_id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $feedback_id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Delete failed or feedback not found.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database prepare failed.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid ID provided.']);
}

$mysqli->close();
exit;