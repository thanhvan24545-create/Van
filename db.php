<?php
// db.php
session_start();

// cấu hình DB — chỉnh sửa theo môi trường của bạn
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', ''); // đặt mật khẩu nếu có

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        $options
    );
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
