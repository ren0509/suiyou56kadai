<?php
// src/update_task.php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user'])) {
    header("Location: /login.php");
    exit;
}

$id = $_POST['id'] ?? null;
$title = trim($_POST['title'] ?? '');
$due_date = $_POST['due_date'] ?? null;
$priority = $_POST['priority'] ?? 2;
$start_time = $_POST['start_time'] ?? null;
$end_time = $_POST['end_time'] ?? null;

// ---------- バリデーション ----------
if ($title === '') {
    $_SESSION['flash_err'] = "タスク内容が空です。";
    header("Location: /edit_task.php?id=".$id);
    exit;
}

// 時刻チェック
$time_regex = '/^\d{2}:\d{2}(:\d{2})?$/';

if ($start_time && !preg_match($time_regex, $start_time)) {
    $_SESSION['flash_err'] = '開始時間の形式が不正です。';
    header("Location: /edit_task.php?id=".$id);
    exit;
}

if ($end_time && !preg_match($time_regex, $end_time)) {
    $_SESSION['flash_err'] = '終了時間の形式が不正です。';
    header("Location: /edit_task.php?id=".$id);
    exit;
}

// 開始 < 終了 のチェック
if ($start_time && $end_time && $end_time < $start_time) {
    $_SESSION['flash_err'] = '終了時間は開始時間より後にしてください。';
    header("Location: /edit_task.php?id=".$id);
    exit;
}

if (!in_array($priority, ['1','2','3'], true)) {
    $_SESSION['flash_err'] = "優先度の値が不正です。";
    header("Location: /edit_task.php?id=".$id);
    exit;
}

// ---------- 更新 ----------
$stmt = $pdo->prepare("
    UPDATE tasks
       SET title = ?, due_date = ?, priority = ?, start_time = ?, end_time = ?
     WHERE id = ? AND user_id = ?
");

$stmt->execute([
    $title,
    $due_date ?: null,
    $priority,
    $start_time ?: null,
    $end_time ?: null,
    $id,
    $_SESSION['user']['id']
]);

// rowCount が 0 でも「正常」であるパターンがあるためチェック強化
if ($stmt->rowCount() === 0) {

    // タスクが存在しない or 他ユーザーのタスクかどうか確認
    $check = $pdo->prepare("SELECT id FROM tasks WHERE id = ? AND user_id = ?");
    $check->execute([$id, $_SESSION['user']['id']]);

    if (!$check->fetch()) {
        $_SESSION['flash_err'] = "タスクが存在しないか、編集権限がありません。";
        header("Location: /index.php");
        exit;
    }

    // 値が同じで更新が行われなかっただけ → 正常
    $_SESSION['flash_msg'] = "変更内容は同じでした。";
} else {
    $_SESSION['flash_msg'] = "タスクを更新しました。";
}

header("Location: /index.php");
exit;
