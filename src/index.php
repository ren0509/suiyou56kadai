<?php
// src/index.php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// タスク取得（優先度 → 日付 → 開始時間 → 作成日時）
$stmt = $pdo->prepare("
    SELECT * FROM tasks 
    WHERE user_id = ? 
    ORDER BY 
        priority ASC,
        CASE WHEN due_date IS NULL THEN 1 ELSE 0 END,
        due_date ASC,
        start_time ASC,
        created_at DESC
");
$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();

// 日付ごとにグループ化
$tasks_by_date = [];
foreach ($rows as $t) {
    $date = $t['due_date'] ?? 'no_date';
    $tasks_by_date[$date][] = $t;
}

include __DIR__ . '/header.php';
?>

<div class="card mb-3">
  <div class="card-body">
    <h4 class="card-title">タスクを追加</h4>

    <form method="post" action="/add_task.php" class="row g-2">

      <div class="col-4">
        <input class="form-control" type="text" name="title" placeholder="タスク内容" required>
      </div>

      <div class="col-2">
        <input class="form-control" type="date" name="due_date">
      </div>

      <div class="col-2">
        <input class="form-control" type="time" name="start_time">
      </div>

      <div class="col-2">
        <input class="form-control" type="time" name="end_time">
      </div>

      <div class="col-2">
        <select name="priority" class="form-select" required>
          <option value="1">高</option>
          <option value="2" selected>中</option>
          <option value="3">低</option>
        </select>
      </div>

      <div class="col-12 mt-2">
        <button class="btn btn-success w-100" type="submit">追加</button>
      </div>

    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">あなたのタスク一覧（予定日ごと）</h4>

    <?php if (empty($rows)): ?>
      <p class="text-muted">タスクはまだありません。</p>

    <?php else: ?>

      <?php foreach ($tasks_by_date as $date => $tasks): ?>

        <!-- 日付見出し -->
        <h5 class="mt-3">
          <?php if ($date === 'no_date'): ?>
            <span class="text-secondary">日付なし</span>
          <?php else: ?>
            <?= htmlspecialchars($date) ?>
          <?php endif; ?>
        </h5>

        <ul class="list-group mb-3">

          <?php foreach ($tasks as $t): ?>

            <?php
              // 優先度バッジ
              $badgeClass = [
                1 => 'badge bg-danger',
                2 => 'badge bg-warning',
                3 => 'badge bg-secondary'
              ][$t['priority']];
            ?>

            <li class="list-group-item d-flex justify-content-between align-items-center">

              <div>
                <!-- 完了状態切り替え -->
                <form method="post" action="/toggle_task.php" style="display:inline;">
                  <input type="hidden" name="id" value="<?= htmlspecialchars($t['id']) ?>">
                  <input type="hidden" name="current" value="<?= htmlspecialchars($t['is_done']) ?>">
                  <button class="btn btn-sm btn-outline-secondary me-2" type="submit">
                    <?= $t['is_done'] ? '未完了にする' : '完了にする' ?>
                  </button>
                </form>

                <!-- 優先度 -->
                <span class="<?= $badgeClass ?>">
                  <?= ['1'=>'高','2'=>'中','3'=>'低'][$t['priority']] ?>
                </span>

                <!-- タスク名 -->
                <span class="<?= $t['is_done'] ? 'text-decoration-line-through text-muted' : '' ?>">
                  <?= htmlspecialchars($t['title']) ?>
                </span>

                <!-- 時間表示 -->
                <?php if ($t['start_time'] || $t['end_time']): ?>
                  <small class="text-muted ms-2">
                    (<?= $t['start_time'] ?: '--:--' ?> 〜 <?= $t['end_time'] ?: '--:--' ?>)
                  </small>
                <?php endif; ?>

              </div>

              <!-- 削除 -->
              <form method="post" action="/delete_task.php"
                    onsubmit="return confirm('本当に削除しますか？');"
                    style="display:inline;">
                <input type="hidden" name="id" value="<?= htmlspecialchars($t['id']) ?>">
                <button class="btn btn-sm btn-danger">削除</button>
              </form>

              <!-- 編集ボタン -->
              <a class="btn btn-sm btn-primary me-2" href="/edit_task.php?id=<?= htmlspecialchars($t['id']) ?>">
                編集
              </a>


            </li>

          <?php endforeach; ?>

        </ul>

      <?php endforeach; ?>

    <?php endif; ?>

  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
