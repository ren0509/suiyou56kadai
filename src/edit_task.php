<?php
// src/edit_task.php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user'])) {
    header("Location: /login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: /index.php");
    exit;
}

// タスク取得
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user']['id']]);
$task = $stmt->fetch();

if (!$task) {
    $_SESSION['flash_err'] = "タスクが存在しません。";
    header("Location: /index.php");
    exit;
}

include __DIR__ . '/header.php';
?>

<div class="card">
  <div class="card-body">
    <h4>タスクを編集</h4>

    <form method="post" action="/update_task.php">
      <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">

      <!-- タスク名 -->
      <div class="mb-2">
        <label class="form-label">タスク内容</label>
        <input class="form-control" type="text" name="title"
               value="<?= htmlspecialchars($task['title']) ?>" required>
      </div>

      <!-- 日付 -->
      <div class="mb-2">
        <label class="form-label">日付</label>
        <input class="form-control" type="date" name="due_date"
               value="<?= htmlspecialchars($task['due_date']) ?>">
      </div>

      <!-- 開始時間 -->
      <div class="mb-2">
        <label class="form-label">開始時間</label>
        <input class="form-control" type="time" name="start_time"
               value="<?= htmlspecialchars($task['start_time']) ?>">
      </div>

      <!-- 終了時間 -->
      <div class="mb-2">
        <label class="form-label">終了時間</label>
        <input class="form-control" type="time" name="end_time"
               value="<?= htmlspecialchars($task['end_time']) ?>">
      </div>

      <!-- 優先度 -->
      <div class="mb-3">
        <label class="form-label">優先度</label>
        <select class="form-select" name="priority">
          <option value="1" <?= $task['priority']==1?'selected':'' ?>>高</option>
          <option value="2" <?= $task['priority']==2?'selected':'' ?>>中</option>
          <option value="3" <?= $task['priority']==3?'selected':'' ?>>低</option>
        </select>
      </div>

      <button class="btn btn-primary" type="submit">更新する</button>
      <a class="btn btn-secondary" href="/index.php">戻る</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
