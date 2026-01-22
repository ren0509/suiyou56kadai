<?php
// src/delete_task.php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: /index.php');
    exit;
}

// 所有者チェックして削除
$stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user']['id']]);

header('Location: /index.php');
exit;
