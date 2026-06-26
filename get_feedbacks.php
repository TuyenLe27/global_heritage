<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

// Lấy các tham số từ URL
$monument_id = isset($_GET['monument_id']) ? (int)$_GET['monument_id'] : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
// --- THAY ĐỔI 1: Hiển thị 6 mục mỗi trang ---
$items_per_page = 6; 
$offset = ($page - 1) * $items_per_page;

$db_error = ['success' => false, 'error' => 'Database query error.'];

// === Đếm tổng số phản hồi để tính số trang ===
if ($monument_id > 0) {
    $stmt_count = $mysqli->prepare("SELECT COUNT(*) as total FROM feedbacks WHERE monument_id = ? AND status = 'approved'");
    if (!$stmt_count) { echo json_encode($db_error); exit; }
    $stmt_count->bind_param('i', $monument_id);
} else {
    $stmt_count = $mysqli->prepare("SELECT COUNT(*) as total FROM feedbacks WHERE monument_id IS NULL AND status = 'approved'");
    if (!$stmt_count) { echo json_encode($db_error); exit; }
}

$total_feedbacks = 0;
if ($stmt_count->execute()) {
    $total_feedbacks = $stmt_count->get_result()->fetch_assoc()['total'];
}
$stmt_count->close();
$total_pages = ceil($total_feedbacks / $items_per_page);


// === Lấy dữ liệu phản hồi cho trang hiện tại ===
if ($monument_id > 0) {
    $stmt_data = $mysqli->prepare("SELECT name, message, rating, created_at FROM feedbacks WHERE monument_id = ? AND status = 'approved' ORDER BY created_at DESC LIMIT ? OFFSET ?");
    if (!$stmt_data) { echo json_encode($db_error); exit; }
    $stmt_data->bind_param('iii', $monument_id, $items_per_page, $offset);
} else {
    $stmt_data = $mysqli->prepare("SELECT name, message, rating, created_at FROM feedbacks WHERE monument_id IS NULL AND status = 'approved' ORDER BY created_at DESC LIMIT ? OFFSET ?");
    if (!$stmt_data) { echo json_encode($db_error); exit; }
    $stmt_data->bind_param('ii', $items_per_page, $offset);
}

$feedbacks = [];
if ($stmt_data->execute()) {
    $feedbacks = $stmt_data->get_result()->fetch_all(MYSQLI_ASSOC);
}
$stmt_data->close();

// Trả về dữ liệu JSON đầy đủ
echo json_encode([
    'success' => true,
    'feedbacks' => $feedbacks,
    'totalPages' => (int)$total_pages,
    'currentPage' => (int)$page
]);

$mysqli->close();
exit;