<?php
// src/login.php
require_once __DIR__ . '/db.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'ユーザー名とパスワードを入力してください。';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            // ログイン成功
            $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
            header('Location: /index.php');
            exit;
        } else {
            $errors[] = '認証に失敗しました。ユーザー名またはパスワードが正しくありません。';
        }
    }
}

include __DIR__ . '/header.php';
?>
<div class="card">
  <div class="card-body">
    <h4 class="card-title">ログイン</h4>

    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="alert alert-success"><?=htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']);?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>';?></ul></div>
    <?php endif; ?>

    <form method="post" action="/login.php">
      <div class="mb-3">
        <label class="form-label">ユーザー名</label>
        <input class="form-control" name="username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">パスワード</label>
        <input class="form-control" type="password" name="password">
      </div>
      <button class="btn btn-primary" type="submit">ログイン</button>
      <a class="btn btn-link" href="/register.php">新規登録</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
