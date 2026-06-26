<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Khởi tạo ngôn ngữ mặc định nếu chưa có
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en'; 
}

// Xử lý thay đổi ngôn ngữ
if (isset($_GET['lang']) && in_array($_GET['lang'], ['vi', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$db_host = 'localhost';
$db_name = 'global_heritage';
$db_user = 'root';
$db_pass = '12345678';

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8');
?>