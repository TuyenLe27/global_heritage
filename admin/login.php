<?php
// File: admin/login.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
// require_once '../includes/functions.php'; 

$current_lang = $_SESSION['lang'] ?? 'vi';

if (isset($_GET['lang_login'])) {
    $_SESSION['lang'] = $_GET['lang_login'] === 'en' ? 'en' : 'vi';
    $current_lang = $_SESSION['lang'];
    $redirect_url = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: " . $redirect_url);
    exit;
}

if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: index.php');
    exit;
}

$login_error_display_key = null;

define('FIXED_ADMIN_USERNAME', 'admin');
define('FIXED_ADMIN_PASSWORD', 'admin123');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if ($username_input === FIXED_ADMIN_USERNAME && $password_input === FIXED_ADMIN_PASSWORD) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_username'] = $username_input; 
        session_regenerate_id(true);
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['login_error_key'] = 'LOGIN_FAILED';
        header('Location: login.php');
        exit;
    }
}

if (isset($_SESSION['login_error_key'])) {
    $login_error_display_key = $_SESSION['login_error_key'];
    unset($_SESSION['login_error_key']);
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_lang === 'en' ? 'Admin Login - Global Heritage' : 'Đăng nhập Admin - Global Heritage'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="shortcut icon" href="../assets/images/logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: linear-gradient(120deg, #a1c4fd 0%, #c2e9fb 100%);
        }
        .login-container {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Bỏ .form-input và .btn-login khỏi đây nếu tất cả class đã được apply trực tiếp trong HTML */
        /* Giữ lại các style không phải utility class của Tailwind nếu có */
        input[type="text"].form-input-custom:focus, /* Đổi tên class để tránh xung đột nếu có */
        input[type="password"].form-input-custom:focus {
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.4); /* blue-500 with opacity */
             /* transition đã được thêm bởi class của Tailwind */
        }
        button.btn-login-custom { /* Đổi tên class */
            transform-style: preserve-3d;
            /* transition đã được thêm bởi class của Tailwind */
        }
        button.btn-login-custom:hover {
            transform: translateY(-2px) scale(1.02);
        }
        button.btn-login-custom:active {
            transform: translateY(0px) scale(0.98);
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }
        .lang-switcher-login { position: absolute; top: 1.5rem; right: 1.5rem; }
      
         .lang-switcher-login img { height: 1em; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="lang-switcher-login">
        <?php 
        $other_lang_login = ($current_lang === 'vi') ? 'en' : 'vi';
        $other_lang_flag_login = ($current_lang === 'vi') ? 'gb' : 'vn';
        $other_lang_text_login = ($current_lang === 'vi') ? 'EN' : 'VI';
        ?>
      
        <a href="login.php?lang_login=<?php echo $other_lang_login; ?>" 
           class="flex items-center space-x-1.5 px-3 py-1.5 text-sm bg-white bg-opacity-80 hover:bg-opacity-100 text-slate-600 hover:text-blue-600 rounded-full shadow transition-colors"
           title="<?php echo $current_lang === 'vi' ? 'Switch to English' : 'Chuyển sang Tiếng Việt'; ?>">
            <img src="https://flagcdn.com/16x12/<?php echo $other_lang_flag_login; ?>.png" alt="<?php echo $other_lang_text_login; ?>">
            <span><?php echo $other_lang_text_login; ?></span>
        </a>
    </div>

    <div class="login-container bg-white p-8 py-10 md:p-12 rounded-xl shadow-2xl w-full max-w-md">
        <div class="text-center mb-8">
            <img src="../assets/images/logo.png" alt="Logo" class="w-20 h-20 mx-auto mb-4">
            <h1 class="text-3xl font-bold text-gray-800">
                <?php echo $current_lang === 'en' ? 'Admin Access' : 'Đăng nhập Quản trị'; ?>
            </h1>
            <p class="text-gray-500 text-sm mt-1"><?php echo $current_lang === 'en' ? 'Please enter your credentials to proceed.' : 'Vui lòng nhập thông tin đăng nhập của bạn.'; ?></p>
        </div>

        <form method="POST" action="login.php" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                    <?php echo $current_lang === 'en' ? 'Username' : 'Tên đăng nhập'; ?>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400"></i>
                    </div>
                    <input type="text" id="username" name="username" 
                           class="form-input-custom w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-0 text-sm text-gray-700 placeholder-gray-400 pl-10" 
                           placeholder="<?php echo $current_lang === 'en' ? 'Enter your username' : 'Nhập tên đăng nhập'; ?>" required
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    <?php echo $current_lang === 'en' ? 'Password' : 'Mật khẩu'; ?>
                </label>
                <div class="relative">
                     <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" id="password" name="password" 
                           class="form-input-custom w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-0 text-sm text-gray-700 placeholder-gray-400 pl-10 pr-10" 
                           placeholder="<?php echo $current_lang === 'en' ? 'Enter your password' : 'Nhập mật khẩu'; ?>" required>
                    <button type="button" id="togglePassword" aria-label="<?php echo $current_lang === 'en' ? 'Toggle password visibility' : 'Chuyển đổi hiển thị mật khẩu'; ?>"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-blue-500 focus:outline-none">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div>
                <button type="submit" 
                        class="btn-login-custom w-full bg-gradient-to-r from-blue-500 to-sky-500 hover:from-blue-600 hover:to-sky-600 text-white font-semibold py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 ease-in-out">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    <?php echo $current_lang === 'en' ? 'Log In' : 'Đăng nhập'; ?>
                </button>
            </div>
             <div class="text-center mt-6">
                <p class="text-xs text-gray-500">
                    &copy; <?php echo date('Y'); ?> Global Heritage. 
                    <?php echo $current_lang === 'en' ? 'All rights reserved.' : 'Bản quyền thuộc về Global Heritage.'; ?>
                </p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }

            <?php if ($login_error_display_key): ?>
            if (typeof Swal !== 'undefined') {
                let errorTitle = '<?php echo $current_lang === 'en' ? 'Login Failed' : 'Đăng nhập thất bại'; ?>';
                let errorMessage = '';
                <?php
                    $error_messages_login_php = [
                        'LOGIN_FAILED' => [
                            'en' => 'Incorrect username or password. Please try again.',
                            'vi' => 'Tên đăng nhập hoặc mật khẩu không đúng. Vui lòng thử lại.'
                        ],
                        'CONFIG_ERROR' => [
                            'en' => 'Configuration error. Please contact the administrator.',
                            'vi' => 'Lỗi cấu hình. Vui lòng liên hệ quản trị viên.'
                        ]
                    ];
                    $js_error_messages_login = json_encode($error_messages_login_php);
                    echo "const errorMessagesLoginJS = $js_error_messages_login;\n";
                    echo "const errorKeyLoginJS = " . json_encode($login_error_display_key) . ";\n";
                    echo "const currentLangLoginJS = " . json_encode($current_lang) . ";\n";
                ?>
                if (errorMessagesLoginJS[errorKeyLoginJS] && errorMessagesLoginJS[errorKeyLoginJS][currentLangLoginJS]) {
                    errorMessage = errorMessagesLoginJS[errorKeyLoginJS][currentLangLoginJS];
                } else { 
                    errorMessage = currentLangLoginJS === 'en' ? 'An unknown error occurred during login.' : 'Đã có lỗi không xác định xảy ra khi đăng nhập.';
                }

                Swal.fire({
                    icon: 'error',
                    title: errorTitle,
                    text: errorMessage,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: '<?php echo $current_lang === 'en' ? 'Try Again' : 'Thử lại'; ?>'
                });
            }
            <?php endif; ?>
        });
    </script>
</body>
</html>