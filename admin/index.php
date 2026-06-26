<?php
// File: admin/index.php (Đã được đơn giản hóa)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Kiểm tra admin
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
$current_lang = $_SESSION['lang'] ?? 'vi';

// Kiểm tra kết nối CSDL
if (!isset($mysqli) || $mysqli->connect_error) {
    error_log("Admin Dashboard: Lỗi kết nối CSDL. Error: " . ($mysqli ? $mysqli->connect_error : 'Biến $mysqli không tồn tại.'));
    die("Không thể kết nối đến cơ sở dữ liệu. Vui lòng kiểm tra cấu hình hoặc liên hệ quản trị viên.");
}

// Xóa bỏ các truy vấn không cần thiết cho di tích và kỳ quan.
// Giữ lại truy vấn cho feedback nếu bạn muốn hiển thị số liệu ở đâu đó, nếu không cũng có thể xóa.
$pending_feedbacks = 0;
$feedbacks_query_str = "SELECT COUNT(feedback_id) as count FROM feedbacks WHERE status = 'pending'";
$pending_feedbacks_res = $mysqli->query($feedbacks_query_str);
if ($pending_feedbacks_res) {
    $row = $pending_feedbacks_res->fetch_assoc();
    if ($row && isset($row['count'])) {
        $pending_feedbacks = (int)$row['count'];
    }
    $pending_feedbacks_res->free_result();
} else {
    error_log("Admin Dashboard: Lỗi truy vấn pending_feedbacks. Query: [$feedbacks_query_str]. Error: " . $mysqli->error);
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_lang === 'en' ? 'Feedback Management - Global Heritage' : 'Quản lý Phản hồi - Global Heritage'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/admin_style.css">
    <link rel="shortcut icon" href="../assets/images/logo.png" type="image/x-icon">
    <style>
        .dashboard-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .dashboard-card:hover { transform: translateY(-6px); box-shadow: 0 12px 24px rgba(0,0,0,0.12); }
        .dashboard-card .card-icon-wrapper {
            transition: transform 0.3s ease; background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%; padding: 1rem; display: inline-flex; margin-bottom: 1rem;
        }
        .dashboard-card:hover .card-icon-wrapper { transform: scale(1.15) rotate(5deg); }
    </style>
</head>
<body class="bg-slate-100">
    
    <?php include '../includes/admin_header.php'; ?>

    <main class="container mx-auto py-10 px-4 flex-grow">
        <div data-aos="fade-down">
            <h1 class="text-3xl md:text-4xl font-bold mb-3 text-center text-slate-800">
                <?php echo $current_lang === 'en' ? 'Feedback Management' : 'Quản lý Phản hồi'; ?>
            </h1>
            <p class="text-center text-slate-600 mb-10 text-md md:text-lg">
                <?php echo $current_lang === 'en' ? 'View, approve, or delete user feedback.' : 'Xem, duyệt hoặc xóa phản hồi của người dùng.'; ?>
            </p>
        </div>

        <section data-aos="fade-up" data-aos-delay="200">
            <div class="flex justify-center">
                <a href="manage_feedback.php" class="dashboard-card block bg-white p-6 py-8 rounded-xl shadow-lg group text-center hover:border-amber-500 border-2 border-transparent w-full max-w-sm">
                    <div class="card-icon-wrapper">
                        <i class="fas fa-envelope-open-text text-5xl text-amber-500 group-hover:text-amber-600 card-icon"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-700 group-hover:text-amber-600 mb-1"><?php echo $current_lang === 'en' ? 'Manage Feedback' : 'Quản lý Phản hồi'; ?></h3>
                    <p class="text-slate-500 text-sm px-2">
                        <?php echo $current_lang === 'en' ? 'View and moderate user feedback.' : 'Xem và kiểm duyệt phản hồi người dùng.'; ?>
                        <?php if ($pending_feedbacks > 0): ?>
                            <span class="inline-block bg-amber-500 text-white text-xs font-bold rounded-full px-2 py-1 ml-2 animate-pulse">
                                <?php echo $pending_feedbacks; ?> <?php echo $current_lang === 'en' ? 'Pending' : 'Đang chờ'; ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </a>
            </div>
        </section>
    </main>

    
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    
    <script>
        AOS.init({
            duration: 700,
            once: true,
            offset: 50
        });
    </script>
</body>
</html>