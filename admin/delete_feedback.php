<?php
// File: admin/delete_feedback.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
// require_once '../includes/functions.php'; // Có thể không cần nếu không dùng hàm nào từ đây

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $feedback_id = (int)$_GET['id'];

    if ($feedback_id > 0) {
        $stmt = $mysqli->prepare("DELETE FROM feedbacks WHERE feedback_id = ?");
        if ($stmt) {
            $stmt->bind_param('i', $feedback_id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $_SESSION['admin_notification'] = [
                        'type' => 'success',
                        'title_en' => 'Deleted!',
                        'title_vi' => 'Đã xóa!',
                        'message_en' => 'Feedback has been successfully deleted.',
                        'message_vi' => 'Phản hồi đã được xóa thành công.'
                    ];
                } else {
                    $_SESSION['admin_notification'] = [
                        'type' => 'warning', // Hoặc 'info'
                        'title_en' => 'Not Found',
                        'title_vi' => 'Không tìm thấy',
                        'message_en' => 'Feedback not found or already deleted.',
                        'message_vi' => 'Không tìm thấy phản hồi hoặc đã được xóa.'
                    ];
                }
            } else {
                $_SESSION['admin_notification'] = [
                    'type' => 'error',
                    'title_en' => 'Delete Error',
                    'title_vi' => 'Lỗi Xóa',
                    'message_en' => 'Error deleting feedback. Database operation failed.',
                    'message_vi' => 'Lỗi xóa phản hồi. Thao tác cơ sở dữ liệu thất bại.'
                ];
                error_log("Execute failed for deleting feedback ID $feedback_id: " . $stmt->error);
            }
            $stmt->close();
        } else {
            $_SESSION['admin_notification'] = [
                'type' => 'error',
                'title_en' => 'Database Error',
                'title_vi' => 'Lỗi Cơ sở dữ liệu',
                'message_en' => 'Failed to prepare delete statement.',
                'message_vi' => 'Lỗi chuẩn bị câu lệnh xóa.'
            ];
            error_log("Prepare failed for deleting feedback: " . $mysqli->error);
        }
    } else {
        $_SESSION['admin_notification'] = [
            'type' => 'error',
            'title_en' => 'Invalid ID',
            'title_vi' => 'ID không hợp lệ',
            'message_en' => 'Invalid Feedback ID provided.',
            'message_vi' => 'ID Phản hồi không hợp lệ được cung cấp.'
        ];
    }
} else {
    $_SESSION['admin_notification'] = [
        'type' => 'warning',
        'title_en' => 'Missing ID',
        'title_vi' => 'Thiếu ID',
        'message_en' => 'No Feedback ID provided for deletion.',
        'message_vi' => 'Không có ID Phản hồi nào được cung cấp để xóa.'
    ];
}

$mysqli->close(); // Đóng kết nối DB trước khi redirect
header('Location: manage_feedback.php');
exit;
?>