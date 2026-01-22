<?php
// src/db.php
// DB接続設定
$DB_HOST = getenv('DB_HOST') ?: 'db';
$DB_PORT = getenv('DB_PORT') ?: '3306';
$DB_NAME = getenv('MYSQL_DATABASE') ?: 'todo_app';
$DB_USER = getenv('MYSQL_USER') ?: 'todo_user';
$DB_PASS = getenv('MYSQL_PASSWORD') ?: 'todo_pass';

$dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (Exception $e) {
    // 本番ではエラーログに書く。ここでは画面に出す（開発向け）
    http_response_code(500);
    echo "DB接続エラー: " . htmlspecialchars($e->getMessage());
    exit;
}
