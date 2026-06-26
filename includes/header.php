<?php
// File: includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$total_visits = getTotalVisits($mysqli);
$current_lang = $_SESSION['lang'] ?? 'vi';

$current_page_name = basename($_SERVER['PHP_SELF']);
$current_hash_fragment = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_FRAGMENT) : null;

$active_section = 'home';
if ($current_page_name === 'index.php') {
    if (!empty($current_hash_fragment)) {
        $active_section = $current_hash_fragment;
    } else {
        $active_section = 'home';
    }
} elseif ($current_page_name === 'monument_detail.php') {
    if (isset($_GET['id'])) {
        $detail_id = (int)$_GET['id'];
        $stmt_check_type = $mysqli->prepare("SELECT is_wonder FROM monuments WHERE monument_id = ?");
        if ($stmt_check_type) {
            $stmt_check_type->bind_param('i', $detail_id);
            $stmt_check_type->execute();
            $result_type = $stmt_check_type->get_result()->fetch_assoc();
            $stmt_check_type->close();
            if ($result_type) {
                $active_section = $result_type['is_wonder'] ? 'wonders' : 'monuments';
            }
        }
    }
}
?>

<header class="header bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto py-3 px-4">
        <div class="flex items-center justify-between">
            <div class="flex-shrink-0 logo-wrapper">
                <a href="/global_heritage/index.php" aria-label="Global Heritage Home">
                    <img src="/global_heritage/assets/images/logo.png" alt="Global Heritage Logo" class="h-12 logo">
                </a>
            </div>

            <nav class="navbar navbar-expand-lg navbar-light bg-transparent p-0" role="navigation" aria-label="Main navigation">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavPublic" aria-controls="navbarNavPublic" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavPublic">
                        <ul class="navbar-nav mx-auto">
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($active_section === 'home') ? 'active' : ''; ?>" href="/global_heritage/index.php#home">
                                    <?php echo $current_lang === 'en' ? 'Home' : 'Trang chủ'; ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($active_section === 'about') ? 'active' : ''; ?>" href="/global_heritage/index.php#about">
                                    <?php echo $current_lang === 'en' ? 'About' : 'Giới thiệu'; ?>
                                </a>
                            </li>
                          
                            <li class="nav-item dropdown-hover-container relative">
                                <a class="nav-link <?php echo (strpos($active_section, 'monuments') === 0) ? 'active' : ''; ?>" href="/global_heritage/index.php#monuments" id="monumentsDropdownPublic" role="button" aria-haspopup="true" aria-expanded="false">
                                    <?php echo $current_lang === 'en' ? 'Monuments' : 'Di tích'; ?>
                                   
                                </a>
                                <div class="dropdown-menu-content absolute left-0 mt-0 w-56 bg-white rounded-md shadow-lg border border-gray-200 z-20 py-1" aria-labelledby="monumentsDropdownPublic"> 
                                    <a class="dropdown-item-custom" href="/global_heritage/index.php#monuments">
                                        <?php echo $current_lang === 'en' ? 'All Monuments' : 'Tất cả Di tích'; ?>
                                    </a>
                                    <hr class="dropdown-divider my-1">
                                    <?php
                                    $zones_public = ['East', 'West', 'South', 'North'];
                                    $zone_translations_public = [
                                        'East' => ['vi' => 'Miền Đông', 'en' => 'East'],
                                        'West' => ['vi' => 'Miền Tây', 'en' => 'West'],
                                        'South' => ['vi' => 'Miền Nam', 'en' => 'South'],
                                        'North' => ['vi' => 'Miền Bắc', 'en' => 'North']
                                    ];
                                    foreach ($zones_public as $zone_p): ?>
                                        <a class="dropdown-item-custom" href="/global_heritage/index.php#monuments-<?php echo strtolower($zone_p); ?>">
                                            <?php echo htmlspecialchars($zone_translations_public[$zone_p][$current_lang]); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($active_section === 'wonders') ? 'active' : ''; ?>" href="/global_heritage/index.php#wonders">
                                    <?php echo $current_lang === 'en' ? 'Wonders' : 'Kỳ quan'; ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($active_section === 'gallery') ? 'active' : ''; ?>" href="/global_heritage/index.php#gallery">
                                    <?php echo $current_lang === 'en' ? 'Gallery' : 'Thư viện'; ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($active_section === 'contact') ? 'active' : ''; ?>" href="/global_heritage/index.php#contact">
                                    <?php echo $current_lang === 'en' ? 'Contact' : 'Liên hệ'; ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($active_section === 'feedback') ? 'active' : ''; ?>" href="/global_heritage/index.php#feedback">
                                    <?php echo $current_lang === 'en' ? 'Feedback' : 'Phản hồi'; ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="flex items-center space-x-4">

                <div class="language-switcher-public relative dropdown-hover-container">
                     <button id="language-toggle-public-btn" class="language-toggle-button-public flex items-center space-x-1.5 px-3 py-2 text-sm text-gray-700 hover:text-blue-600 rounded-md hover:bg-gray-50 transition-colors" type="button" aria-expanded="false" aria-haspopup="true">
                        <img src="https://flagcdn.com/16x12/<?php echo $current_lang === 'en' ? 'gb' : 'vn'; ?>.png" srcset="https://flagcdn.com/32x24/<?php echo $current_lang === 'en' ? 'gb' : 'vn'; ?>.png 2x" alt="<?php echo $current_lang === 'en' ? 'English Flag' : 'Vietnamese Flag'; ?>" class="h-4 w-auto flex-shrink-0">
                        <span class="font-medium"><?php echo $current_lang === 'en' ? 'EN' : 'VI'; ?></span>
                    </button>
                    <div class="dropdown-menu-content absolute right-0 mt-0 w-40 bg-white rounded-md shadow-lg border border-gray-200 z-20 text-sm py-1" aria-labelledby="language-toggle-public-btn"> 
                        <a href="?lang=vi" class="dropdown-item-custom">
                            <img src="https://flagcdn.com/16x12/vn.png" srcset="https://flagcdn.com/32x24/vn.png 2x" alt="Vietnamese" class="mr-2 h-4 w-auto"> Tiếng Việt
                        </a>
                        <a href="?lang=en" class="dropdown-item-custom">
                            <img src="https://flagcdn.com/16x12/gb.png" srcset="https://flagcdn.com/32x24/gb.png 2x" alt="English" class="mr-2 h-4 w-auto"> English
                        </a>
                    </div>
                </div>

                <div class="flex-shrink-0 visitor-count-public">
                    <span class="badge-visits-public">
                        <i class="fas fa-users mr-1.5 text-sky-500"></i>
                        <span class="font-medium text-slate-600"><?php echo htmlspecialchars($total_visits); ?></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <style>
     
        .header.scrolled { box-shadow: 0 3px 10px rgba(0, 0, 0, 0.07); }
        .logo-wrapper:hover .logo { transform: scale(1.08); }
        .logo { transition: transform 0.2s ease-out; border-radius: <?php echo strpos($logo_path ?? '', 'placeholder') !== false ? '0' : '50%'; ?>; }

        .navbar-nav { display: flex; gap: 1.25rem; }
        .nav-item { position: relative; } /* Quan trọng cho dropdown-hover-container */
        .nav-link {
            font-size: 1.05rem; font-weight: 500;
            padding: 0.5rem 0.1rem; color: #4A5568;
            transition: color 0.2s ease-in-out;
            position: relative; text-decoration: none;
        }
        .nav-link:hover { color: #2563EB !important; }
        .nav-link.active { color: #3B82F6 !important; font-weight: 500; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 50%;
            transform: translateX(-50%); width: 0; height: 2px;
            background-color: #3B82F6; transition: width 0.25s ease-out;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        .badge-visits-public {
            display: inline-flex; align-items: center; padding: 0.35rem 0.85rem;
            background-color: #f0f9ff; border: 1px solid #e0f2fe; color: #38bdf8;
            border-radius: 9999px; font-size: 0.875rem;
        }
        .badge-visits-public .fa-users { color: #0ea5e9; }

        /* Chung cho Dropdown Hover (Public Header) */
      
        /* Bỏ mũi tên của Bootstrap nếu vô tình có class dropdown-toggle */
        .dropdown-hover-container .nav-link.dropdown-toggle::after,
        .language-switcher-public .language-toggle-button-public.dropdown-toggle::after { 
            display: none !important; 
        }

        .dropdown-hover-container .dropdown-menu-content,
        .language-switcher-public .dropdown-menu-content {
            display: none;
            opacity: 0;
            visibility: hidden;
            /* position, top, left, z-index, min-width, etc. đã được Tailwind và inline style xử lý */
            transform: translateY(10px); /* Hiệu ứng trượt nhẹ xuống */
            transition: opacity 0.2s ease-in-out, transform 0.2s ease-in-out, visibility 0s linear 0.2s;
        }
        .dropdown-hover-container:hover .dropdown-menu-content,
        .language-switcher-public:hover .dropdown-menu-content { /* Chỉ cần hover vào container cha */
            display: block; /* Hoặc 'flex' nếu menu con là flex container */
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            transition-delay: 0s; /* Áp dụng transition ngay khi hiện */
        }
        /* Giữ menu mở khi di chuột vào chính menu con */
        /* Không cần thiết nếu .dropdown-hover-container:hover đã đủ bao quát */
        /* .dropdown-hover-container .dropdown-menu-content:hover,
        .language-switcher-public .dropdown-menu-content:hover {
            display: block; opacity: 1; visibility: visible; transform: translateY(0);
        }
        */

        .dropdown-item-custom { /* Style cho các mục trong dropdown */
            display: flex; /* Để icon và text thẳng hàng */
            align-items: center;
            width: 100%;
            padding: 0.6rem 1rem; /* Tăng padding cho dễ click */
            clear: both;
            font-weight: 400;
            color: #374151; /* gray-700 */
            text-align: inherit;
            text-decoration: none;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .dropdown-item-custom:hover {
            color: #1d4ed8; /* blue-700 */
            background-color: #f3f4f6; /* gray-100 */
        }
        .dropdown-menu-public .dropdown-divider { margin: 0.3rem 0; }
        .dropdown-item-custom img { height: 12px; }


        @media (max-width: 991px) { /* lg breakpoint */
            .header { background: #fff; }
            .navbar-nav { gap: 0.25rem; padding-top: 0.5rem; padding-bottom: 0.5rem; text-align:left; }
            .nav-link { font-size: 1rem; padding: 0.6rem 1rem; }
            .nav-link::after { display: none; }
            /* Trên mobile, dropdown sẽ được toggle bởi Bootstrap collapse, không phải hover */
            .dropdown-hover-container .dropdown-menu-content,
            .language-switcher-public .dropdown-menu-content {
                display: none !important; /* Luôn ẩn CSS hover trên mobile */
                /* Bootstrap sẽ quản lý class 'show' cho menu con trong navbar-collapse */
            }
            #navbarNavPublic .dropdown-hover-container .dropdown-menu-content { /* Style riêng cho dropdown trong menu mobile */
                 position: static; box-shadow: none; border: none; background-color: #f9fafb; 
                 margin-top:0; transform: none; opacity:1; visibility: visible; display:block; 
                 padding-left: 1rem; /* Thụt lề các mục con */
            }
            #navbarNavPublic .language-switcher-public {display: none;} /* Ẩn language switcher dạng hover trong menu mobile */
            .logo { height: 36px; }
        }
    </style>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('header.header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
    // Logic active link cho public header đã có trong main.js hoặc PHP
    // Bootstrap JS sẽ xử lý navbar-toggler cho mobile.
    // Dropdown hover giờ được xử lý bằng CSS.
});
</script>