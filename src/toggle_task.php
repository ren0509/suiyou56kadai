<?php
// src/toggle_task.php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
$current = intval($_POST['current'] ?? 0);
if ($id <= 0) {
    header('Location: /index.php');
    exit;
}

$new = $current ? 0 : 1;
$stmt = $pdo->prepare('UPDATE tasks SET is_done = ? WHERE id = ? AND user_id = ?');
$stmt->execute([$new, $id, $_SESSION['user']['id']]);

header('Location: /index.php');
exit;
