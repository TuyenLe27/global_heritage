<?php
// File: includes/admin_header.php (Đã tối ưu)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_lang = $_SESSION['lang'] ?? 'vi';
$total_visits = getTotalVisits($mysqli);

$current_page_for_lang_switcher = basename($_SERVER['PHP_SELF']);
$query_params = [];
parse_str($_SERVER['QUERY_STRING'] ?? '', $query_params);
unset($query_params['lang']);
$query_string_for_lang_switcher = http_build_query($query_params);

// --- THAY ĐỔI 1: Xóa bỏ các trang không cần thiết khỏi điều hướng ---
$admin_pages_nav = [
    'index.php' => ['en' => 'Dashboard', 'vi' => 'Bảng điều khiển'],
    'manage_feedback.php' => ['en' => 'Feedback', 'vi' => 'Phản hồi'],
];
?>

<header class="header bg-white shadow-md fixed top-0 left-0 w-full z-50">
    <div class="container mx-auto py-2.5 px-4"> 
        <div class="flex items-center justify-between">
            <div class="flex-shrink-0 logo-wrapper">
                <a href="index.php" class="flex items-center text-xl font-semibold text-gray-700 hover:text-blue-600 transition-colors duration-200">
                    <img src="../assets/images/logo.png" alt="Logo" class="h-10 logo mr-2"> 
                    <span class="hidden sm:inline">Admin</span>
                </a>
            </div>

            
            <nav class="navbar-admin-desktop hidden md:flex items-center"> 
                <ul class="flex items-center space-x-3"> 
                    <?php foreach ($admin_pages_nav as $page_file => $page_names): ?>
                    <li>
                        <a class="nav-link <?php echo ($current_page_for_lang_switcher === $page_file) ? 'active' : ''; ?>" href="<?php echo $page_file; ?>">
                            <?php echo htmlspecialchars($page_names[$current_lang]); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <li>
                        <a class="nav-link nav-link-main-site" href="../index.php">
                            <i class="fas fa-home mr-1.5"></i> <?php echo $current_lang === 'en' ? 'Main Site' : 'Trang chính'; ?>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="flex items-center space-x-3"> 
                <div class="flex-shrink-0 visitor-count">
                    <span class="badge-visits-admin">
                        <i class="fas fa-users mr-1 text-blue-500"></i>
                        <span class="font-medium text-gray-700 text-sm"><?php echo htmlspecialchars($total_visits); ?></span>
                    </span>
                </div>

                <div class="language-switcher-container relative">
                    <button id="language-toggle-admin-btn" class="language-toggle-button-admin flex items-center space-x-1.5 px-2.5 py-1.5 text-sm text-gray-700 hover:text-blue-600 hover:bg-gray-100 rounded-md transition-colors" type="button" aria-expanded="false" aria-haspopup="true">
                        <img src="https://flagcdn.com/16x12/<?php echo $current_lang === 'en' ? 'gb' : 'vn'; ?>.png" srcset="https://flagcdn.com/32x24/<?php echo $current_lang === 'en' ? 'gb' : 'vn'; ?>.png 2x" alt="<?php echo $current_lang === 'en' ? 'English Flag' : 'Vietnamese Flag'; ?>" class="h-3.5 w-auto flex-shrink-0">
                        <span class="font-medium"><?php echo $current_lang === 'en' ? 'EN' : 'VI'; ?></span>
                    </button>
                    <div class="language-dropdown-content absolute right-0 mt-0 w-36 bg-white rounded-md shadow-lg border border-gray-200 z-20 text-sm py-1">
                        <a href="<?php echo htmlspecialchars($current_page_for_lang_switcher . '?lang=vi' . (!empty($query_string_for_lang_switcher) ? '&' . $query_string_for_lang_switcher : '')); ?>" class="language-dropdown-item">
                            <img src="https://flagcdn.com/16x12/vn.png" srcset="https://flagcdn.com/32x24/vn.png 2x" alt="Vietnamese" class="mr-2 h-3.5 w-auto"> Tiếng Việt
                        </a>
                        <a href="<?php echo htmlspecialchars($current_page_for_lang_switcher . '?lang=en' . (!empty($query_string_for_lang_switcher) ? '&' . $query_string_for_lang_switcher : '')); ?>" class="language-dropdown-item">
                            <img src="https://flagcdn.com/16x12/gb.png" srcset="https://flagcdn.com/32x24/gb.png 2x" alt="English" class="mr-2 h-3.5 w-auto"> English
                        </a>
                    </div>
                </div>
                
                <a href="logout.php" class="nav-link-logout-admin hidden md:flex items-center text-sm">
                    <i class="fas fa-sign-out-alt mr-1"></i>
                    <span><?php echo $current_lang === 'en' ? 'Logout' : 'Đăng xuất'; ?></span>
                </a>

                <button class="md:hidden navbar-toggler-admin-custom text-gray-600 hover:text-blue-600 focus:outline-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminMobileMenu" aria-controls="adminMobileMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>

        <div class="collapse md:hidden" id="adminMobileMenu">
            <nav class="pt-2 pb-3 border-t border-gray-200 mt-2">
                <?php foreach ($admin_pages_nav as $page_file => $page_names): ?>
                    <a href="<?php echo $page_file; ?>"
                       class="nav-link-admin-mobile <?php echo ($current_page_for_lang_switcher === $page_file) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($page_names[$current_lang]); ?>
                    </a>
                <?php endforeach; ?>
                <a href="../index.php" class="nav-link-admin-mobile nav-link-main-site-mobile">
                    <i class="fas fa-home mr-2"></i><?php echo $current_lang === 'en' ? 'Main Site' : 'Trang chính'; ?>
                </a>
                <a href="logout.php" class="nav-link-admin-mobile logout-btn-mobile">
                    <i class="fas fa-sign-out-alt mr-2"></i><?php echo $current_lang === 'en' ? 'Logout' : 'Đăng xuất'; ?>
                </a>
            </nav>
        </div>
    </div>

    <style>
        /* CSS cũ của bạn giữ nguyên */
        .header.scrolled { box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); }
        .logo-wrapper:hover .logo { transform: scale(1.05); }
        .logo { transition: transform 0.2s ease-out; }
        .navbar-admin-desktop .nav-link { font-size: 0.9rem; font-weight: 500; padding: 0.6rem 0.8rem; color: #4B5563; transition: color 0.2s ease, background-color 0.2s ease; position: relative; text-decoration: none; border-radius: 0.375rem; margin: 0 0.2rem; }
        .navbar-admin-desktop .nav-link::after { content: ''; position: absolute; bottom: 0.25rem; left: 50%; transform: translateX(-50%); width: 0; height: 2px; background-color: #3B82F6; transition: width 0.25s ease-out; }
        .navbar-admin-desktop .nav-link:hover { color: #2563EB !important; background-color: #EFF6FF; }
        .navbar-admin-desktop .nav-link:hover::after,
        .navbar-admin-desktop .nav-link.active::after { width: 80%; }
        .navbar-admin-desktop .nav-link.active { color: #3B82F6 !important; font-weight: 500; }
        
        /* --- THAY ĐỔI 3: Thêm style cho nút "Trang chính" --- */
        .navbar-admin-desktop .nav-link-main-site {
            background-color: #f3f4f6; /* Nền xám nhạt */
            border: 1px solid #e5e7eb;
            color: #374151; /* Chữ xám đậm */
        }
        .navbar-admin-desktop .nav-link-main-site:hover {
            background-color: #e5e7eb;
            border-color: #d1d5db;
            color: #1f2937 !important;
        }
        .navbar-admin-desktop .nav-link-main-site::after {
            display: none; /* Bỏ gạch chân cho nút này */
        }
        
        .badge-visits-admin { display: inline-flex; align-items: center; padding: 0.3rem 0.6rem; background-color: #E0F2FE; border-radius: 0.375rem; font-size: 0.8rem; }
        .badge-visits-admin .fa-users { color: #3B82F6; }
        
        .language-switcher-container .language-toggle-button-admin::after { display: none !important; }
        .language-switcher-container .language-dropdown-content { display: none; opacity: 0; visibility: hidden; transform: translateY(5px); transition: opacity 0.15s ease-in-out, transform 0.15s ease-in-out, visibility 0s linear 0.15s; }
        .language-switcher-container:hover .language-dropdown-content, .language-switcher-container .language-toggle-button-admin:focus + .language-dropdown-content, .language-switcher-container .language-dropdown-content:hover { display: block; opacity: 1; visibility: visible; transform: translateY(0); transition-delay: 0s; }
        .language-dropdown-item { display: flex; align-items: center; padding: 0.5rem 0.75rem; color: #374151; transition: background-color 0.2s ease, color 0.2s ease; }
        .language-dropdown-item:hover { background-color: #f3f4f6; color: #1d4ed8; }
        .language-dropdown-item img { height: 12px; }

        .nav-link-logout-admin { padding: 0.5rem 0.75rem; border-radius: 0.375rem; font-weight: 500; color: #64748B; transition: background-color 0.2s ease, color 0.2s ease; font-size: 0.9rem; }
        .nav-link-logout-admin:hover { background-color: #FFE4E6; color: #DC2626; }
        
        /* Mobile Menu Styles */
        .nav-link-admin-mobile { display: block; padding: 0.6rem 1rem; border-radius: 0.375rem; font-weight: 500; color: #374151; transition: background-color 0.2s ease, color 0.2s ease; font-size: 0.95rem; }
        .nav-link-admin-mobile:hover { background-color: #E0F2FE; color: #0284C7; }
        .nav-link-admin-mobile.active { color: #0284C7 !important; font-weight: 600; background-color: #F0F9FF; }
        
        /* Style cho nút "Trang chính" trên mobile */
        .nav-link-main-site-mobile {
            margin-top: 0.5rem;
            border-top: 1px solid #e5e7eb;
            padding-top: 0.75rem;
            background-color: #f9fafb;
        }

        .logout-btn-mobile { color: #EF4444 !important; }
        .logout-btn-mobile:hover { background-color: #FEE2E2 !important; color: #B91C1C !important; }

        /* Style cho toast notification */
        .swal2-popup.swal2-toast { box-shadow: 0 0 1em rgba(0,0,0,.15) !important; font-size: 0.9rem !important; }
        .swal2-title { font-size: 1rem !important; }
        .swal2-html-container {font-size: 0.875rem !important; }
        .swal2-timer-progress-bar { background: rgba(0,0,0,0.2) !important; }
    </style>
</header>

<script>
// Script của bạn giữ nguyên, không cần thay đổi
document.addEventListener('DOMContentLoaded', function () {
    const headerElement = document.querySelector('header.header.fixed');
    function adjustBodyPadding() {
        if (headerElement) {
            const headerHeight = headerElement.offsetHeight;
            document.body.style.paddingTop = headerHeight + 'px';
        }
    }

    if (headerElement) {
        adjustBodyPadding();
        window.addEventListener('resize', adjustBodyPadding);
        window.addEventListener('scroll', function () {
            if (window.scrollY > 10) {
                headerElement.classList.add('scrolled');
            } else {
                headerElement.classList.remove('scrolled');
            }
        });
    }

    <?php if (isset($_SESSION['admin_notification'])): ?>
    <?php
        $notification = $_SESSION['admin_notification'];
        $swal_icon = json_encode($notification['type'] ?? 'info');
        $swal_title_en = json_encode($notification['title_en'] ?? ($notification['type'] === 'success' ? 'Success!' : 'Notice!'));
        $swal_title_vi = json_encode($notification['title_vi'] ?? ($notification['type'] === 'success' ? 'Thành công!' : 'Thông báo!'));
        $swal_message_en = json_encode($notification['message_en'] ?? '');
        $swal_message_vi = json_encode($notification['message_vi'] ?? '');
        $current_lang_js = json_encode($current_lang);
    ?>
    if (typeof Swal !== 'undefined') {
        const lang = <?php echo $current_lang_js; ?>;
        Swal.fire({
            icon: <?php echo $swal_icon; ?>,
            title: lang === 'en' ? <?php echo $swal_title_en; ?> : <?php echo $swal_title_vi; ?>,
            html: lang === 'en' ? <?php echo $swal_message_en; ?> : <?php echo $swal_message_vi; ?>,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    } else { 
        const lang_fb = <?php echo $current_lang_js; ?>;
        alert(lang_fb === 'en' ? <?php echo $swal_message_en; ?> : <?php echo $swal_message_vi; ?>);
    }
    <?php unset($_SESSION['admin_notification']); ?>
    <?php endif; ?>
});
</script>