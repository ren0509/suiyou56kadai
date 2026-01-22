<?php
// src/add_task.php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$due_date = $_POST['due_date'] ?? null;
$priority = $_POST['priority'] ?? 2;

// ★追加：開始・終了時間
$start_time = $_POST['start_time'] ?? null;
$end_time = $_POST['end_time'] ?? null;

// ---------- バリデーション ----------
if ($title === '') {
    $_SESSION['flash_err'] = 'タスク内容が空です。';
    header('Location: /index.php');
    exit;
}

if ($due_date === null || $due_date === '') {
    $_SESSION['flash_err'] = '日付を入力してください。';
    header('Location: /index.php');
    exit;
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_date)) {
    $_SESSION['flash_err'] = '日付形式が正しくありません。';
    header('Location: /index.php');
    exit;
}

if (!in_array($priority, ['1','2','3'], true)) {
    $_SESSION['flash_err'] = '優先度の値が不正です。';
    header('Location: /index.php');
    exit;
}

// ★追加：時間形式のチェック（00:00 〜 23:59）
$time_regex = '/^\d{2}:\d{2}(:\d{2})?$/';

if ($start_time !== null && $start_time !== '' && !preg_match($time_regex, $start_time)) {
    $_SESSION['flash_err'] = '開始時間の形式が正しくありません。';
    header('Location: /index.php');
    exit;
}

if ($end_time !== null && $end_time !== '' && !preg_match($time_regex, $end_time)) {
    $_SESSION['flash_err'] = '終了時間の形式が正しくありません。';
    header('Location: /index.php');
    exit;
}

// 終了時間が開始時間より前 → エラー
if ($start_time && $end_time && $end_time < $start_time) {
    $_SESSION['flash_err'] = '終了時間は開始時間より後にしてください。';
    header('Location: /index.php');
    exit;
}

// ---------- 登録 ----------
$stmt = $pdo->prepare(
    'INSERT INTO tasks (user_id, title, due_date, priority, start_time, end_time)
     VALUES (?, ?, ?, ?, ?, ?)'
);

$stmt->execute([
    $_SESSION['user']['id'],
    $title,
    $due_date,
    $priority,
    $start_time ?: null,
    $end_time ?: null
]);

header('Location: /index.php');
exit;
