<?php
// src/register.php
require_once __DIR__ . '/db.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') $errors[] = 'ユーザー名を入力してください。';
    if ($password === '') $errors[] = 'パスワードを入力してください。';
    if (strlen($password) < 6) $errors[] = 'パスワードは6文字以上にしてください。';

    if (empty($errors)) {
        // 重複チェック
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'そのユーザー名は既に使われています。';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);
            $_SESSION['flash'] = '登録が完了しました。ログインしてください。';
            header('Location: /login.php');
            exit;
        }
    }
}

include __DIR__ . '/header.php';
?>
<div class="card">
  <div class="card-body">
    <h4 class="card-title">ユーザー登録</h4>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?>
            <li><?=htmlspecialchars($e)?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="/register.php">
      <div class="mb-3">
        <label class="form-label">ユーザー名</label>
        <input class="form-control" name="username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">パスワード</label>
        <input class="form-control" type="password" name="password">
        <div class="form-text">6文字以上推奨。</div>
      </div>
      <button class="btn btn-primary" type="submit">登録</button>
      <a class="btn btn-link" href="/login.php">ログインへ</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
