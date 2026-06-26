<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';

// Chuẩn bị response dạng JSON
header('Content-Type: application/json');

// Kiểm tra quyền admin
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

// Chỉ chấp nhận phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Lấy dữ liệu từ POST
$feedback_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';
$new_status = '';

if ($action === 'approve') $new_status = 'approved';
elseif ($action === 'reject') $new_status = 'rejected';
elseif ($action === 'pending') $new_status = 'pending';

// Kiểm tra dữ liệu hợp lệ
if ($feedback_id > 0 && !empty($new_status)) {
    $stmt = $mysqli->prepare("UPDATE feedbacks SET status = ? WHERE feedback_id = ?");
    if ($stmt) {
        $stmt->bind_param('si', $new_status, $feedback_id);
        if ($stmt->execute()) {
            // Trả về kết quả thành công cùng trạng thái mới
            echo json_encode(['success' => true, 'new_status' => $new_status]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database prepare failed.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data provided.']);
}

$mysqli->close();
exit;