<?php
// File: manage_feedback.php (Phiên bản AJAX)
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

$current_lang = $_SESSION['lang'] ?? 'vi';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// --- PHẦN XỬ LÝ ACTION Ở ĐẦU FILE ĐÃ ĐƯỢC XÓA BỎ ---
// Logic giờ đây nằm trong các file ajax_*.php

$feedbacks = $mysqli->query("SELECT f.* FROM feedbacks f ORDER BY f.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback (AJAX)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="../assets/images/logo.png" type="image/x-icon">
    <style>

            body { background: #f8f9fa; }
        .table-container { background: #ffffff; border-radius: 0.75rem; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.075); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.9rem 1.1rem; text-align: left; border-bottom: 1px solid #dee2e6; vertical-align: middle; }
        th { background-color: #e9ecef; color: #212529; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; }
        tr:hover { background-color: #f1f3f5; }
        td { color: #495057; }
        .message-full { white-space: pre-wrap; word-wrap: break-word; max-width: 300px; }
        .star-rating { display: flex; gap: 2px; font-size: 0.9rem; }
        .star-rating .star.filled { color: #ffc107; }
        .star-rating .star { color: #ced4da; }
        .status-badge { padding: 0.25em 0.6em; font-size: 0.75em; font-weight: 700; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: 0.25rem; }
        .status-pending { background-color: #ffc107; color: #212529; }
        .status-approved { background-color: #198754; color: white; }
        .status-rejected { background-color: #dc3545; color: white; }
        .action-buttons .btn-sm { margin-right: 0.3rem; margin-bottom: 0.3rem; }
        @media (max-width: 768px) {
            th, td { font-size: 0.8rem; padding: 0.6rem; }
            .message-full { max-width: 200px; }
        }
        @keyframes highlight-fade { from { background-color: #fff3cd; } to { background-color: transparent; } }
        .table-row-highlight { animation: highlight-fade 3s ease-out; }
    </style>
</head>
<body>
    <?php include '../includes/admin_header.php'; ?>
    <main class="container mx-auto py-8 flex-grow">
        <h2><?php echo $current_lang === 'en' ? 'Manage Feedback' : 'Quản lý phản hồi'; ?></h2>
        <div class="table-container">
            <table id="feedback-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?php echo $current_lang === 'en' ? 'Item' : 'Đối tượng'; ?></th>
                        <th><?php echo $current_lang === 'en' ? 'Name' : 'Tên'; ?></th>
                        <th>Email</th>
                        <th><?php echo $current_lang === 'en' ? 'Feedback' : 'Phản hồi'; ?></th>
                        <th><?php echo $current_lang === 'en' ? 'Rating' : 'Đánh giá'; ?></th>
                        <th><?php echo $current_lang === 'en' ? 'Status' : 'Trạng thái'; ?></th>
                        <th><?php echo $current_lang === 'en' ? 'Time' : 'Thời gian'; ?></th>
                        <th><?php echo $current_lang === 'en' ? 'Actions' : 'Hành động'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedbacks)): ?>
                        <tr><td colspan="9" class="text-center">No feedback available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($feedbacks as $feedback): ?>
                            <tr id="feedback-<?php echo $feedback['feedback_id']; ?>">
                                <td><?php echo $feedback['feedback_id']; ?></td>
                                <td><?php echo !empty($feedback['monument_id']) ? htmlspecialchars(getTranslation($mysqli, $feedback['monument_id'], null, 'name') ?: 'Item #'.$feedback['monument_id']) : ($current_lang === 'en' ? 'General' : 'Chung'); ?></td>
                                <td><?php echo htmlspecialchars($feedback['name']); ?></td>
                                <td><a href="mailto:<?php echo htmlspecialchars($feedback['email']); ?>"><?php echo htmlspecialchars($feedback['email']); ?></a></td>
                                <td><div style="max-height: 100px; overflow-y: auto; white-space: pre-wrap;"><?php echo htmlspecialchars($feedback['message']); ?></div></td>
                                <td><div class="star-rating text-yellow-400"><?php for ($i=1; $i<=5; $i++) echo '<i class="fa'.($i<=$feedback['rating']?'s':'r').' fa-star"></i>'; ?></div></td>
                                <td class="status-cell">
                                    <?php
                                        $status_map = ['pending' => ['class' => 'bg-yellow-500', 'text_en' => 'Pending', 'text_vi' => 'Chờ duyệt'], 'approved' => ['class' => 'bg-green-500', 'text_en' => 'Approved', 'text_vi' => 'Đã duyệt'], 'rejected' => ['class' => 'bg-red-500', 'text_en' => 'Rejected', 'text_vi' => 'Từ chối']];
                                        $s = $status_map[$feedback['status']] ?? $status_map['pending'];
                                    ?>
                                    <span class="status-badge px-2 py-1 text-xs font-bold text-white rounded-full <?php echo $s['class']; ?>">
                                        <?php echo $current_lang === 'en' ? $s['text_en'] : $s['text_vi']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($feedback['created_at'])); ?></td>
                                <td class="action-buttons whitespace-nowrap">
                                    <button <?php if ($feedback['status'] === 'approved') echo 'style="display:none;"'; ?> data-action="approve" data-id="<?php echo $feedback['feedback_id']; ?>" class="btn btn-sm btn-success action-btn" title="Approve"><i class="fas fa-check"></i></button>
                                    <button <?php if ($feedback['status'] === 'rejected') echo 'style="display:none;"'; ?> data-action="reject" data-id="<?php echo $feedback['feedback_id']; ?>" class="btn btn-sm btn-warning action-btn" title="Reject"><i class="fas fa-times"></i></button>
                                    <button <?php if ($feedback['status'] === 'pending') echo 'style="display:none;"'; ?> data-action="pending" data-id="<?php echo $feedback['feedback_id']; ?>" class="btn btn-sm btn-secondary action-btn" title="Set to Pending"><i class="fas fa-undo"></i></button>
                                    <button data-action="delete" data-id="<?php echo $feedback['feedback_id']; ?>" class="btn btn-sm btn-danger action-btn" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function() {
            const notyf = new Notyf({ duration: 2000, position: { x: 'right', y: 'top' }, dismissible: true });
            const currentLang = '<?php echo $current_lang; ?>';
            const statusMap = {
                pending: { class: 'bg-yellow-500', text_en: 'Pending', text_vi: 'Chờ duyệt' },
                approved: { class: 'bg-green-500', text_en: 'Approved', text_vi: 'Đã duyệt' },
                rejected: { class: 'bg-red-500', text_en: 'Rejected', text_vi: 'Từ chối' }
            };

            // Dùng event delegation cho tất cả các nút action
            $('#feedback-table').on('click', '.action-btn', function() {
                const button = $(this);
                const action = button.data('action');
                const id = button.data('id');
                const row = button.closest('tr');

                if (action === 'delete') {
                    handleDelete(id, row);
                } else {
                    handleStatusUpdate(id, action, row);
                }
            });

            function handleStatusUpdate(id, action, row) {
                $.ajax({
                    url: 'ajax_update_feedback_status.php',
                    type: 'POST',
                    data: { id: id, action: action },
                    dataType: 'json',
                    beforeSend: function() {
                        row.find('.action-btn').prop('disabled', true); // Vô hiệu hóa nút
                    },
                    success: function(response) {
                        if (response.success) {
                            notyf.success(currentLang === 'vi' ? 'Cập nhật thành công!' : 'Update successful!');
                            
                            // Cập nhật giao diện
                            updateRowUI(row, response.new_status);
                        } else {
                            notyf.error(response.message || (currentLang === 'vi' ? 'Có lỗi xảy ra.' : 'An error occurred.'));
                        }
                    },
                    error: function() {
                        notyf.error(currentLang === 'vi' ? 'Lỗi kết nối máy chủ.' : 'Server connection error.');
                    },
                    complete: function() {
                        row.find('.action-btn').prop('disabled', false); // Kích hoạt lại nút
                    }
                });
            }

            function handleDelete(id, row) {
                Swal.fire({
                    title: currentLang === 'vi' ? 'Bạn có chắc không?' : 'Are you sure?',
                    text: currentLang === 'vi' ? "Bạn sẽ không thể hoàn tác!" : "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: currentLang === 'vi' ? 'Vâng, xóa nó!' : 'Yes, delete it!',
                    cancelButtonText: currentLang === 'vi' ? 'Hủy' : 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'ajax_delete_feedback.php',
                            type: 'POST',
                            data: { id: id },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    notyf.success(currentLang === 'vi' ? 'Đã xóa thành công.' : 'Deleted successfully.');
                                    row.fadeOut(400, function() {
                                        $(this).remove();
                                    });
                                } else {
                                    notyf.error(response.message || (currentLang === 'vi' ? 'Lỗi khi xóa.' : 'Error on deletion.'));
                                }
                            },
                            error: function() {
                                notyf.error(currentLang === 'vi' ? 'Lỗi kết nối.' : 'Connection error.');
                            }
                        });
                    }
                });
            }

            function updateRowUI(row, newStatus) {
                // Cập nhật status badge
                const statusInfo = statusMap[newStatus];
                const statusBadge = row.find('.status-cell .status-badge');
                statusBadge.attr('class', 'status-badge px-2 py-1 text-xs font-bold text-white rounded-full ' + statusInfo.class);
                statusBadge.text(currentLang === 'vi' ? statusInfo.text_vi : statusInfo.text_en);

                // Cập nhật các nút action
                row.find('.action-btn').show(); // Hiện tất cả các nút
                if (newStatus === 'approved') row.find('button[data-action="approve"]').hide();
                if (newStatus === 'rejected') row.find('button[data-action="reject"]').hide();
                if (newStatus === 'pending') row.find('button[data-action="pending"]').hide();

                // Highlight dòng
                row.addClass('table-row-highlight');
                setTimeout(() => row.removeClass('table-row-highlight'), 3000);
            }
        });
    </script>
</body>
</html>