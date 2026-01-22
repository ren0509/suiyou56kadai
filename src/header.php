<?php
// src/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>ToDo アプリ</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .done { text-decoration: line-through; color: #6c757d; }
    .container { max-width: 800px; padding-top: 30px; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="/index.php">ToDo App</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><span class="nav-link">ようこそ <?=htmlspecialchars($_SESSION['user']['username'])?></span></li>
          <li class="nav-item"><a class="nav-link" href="/logout.php">ログアウト</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/login.php">ログイン</a></li>
          <li class="nav-item"><a class="nav-link" href="/register.php">登録</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container">

<?php if (!empty($_SESSION['flash_msg'])): ?>
  <div class="alert alert-success my-3">
    <?= htmlspecialchars($_SESSION['flash_msg']) ?>
    <?php unset($_SESSION['flash_msg']); ?>
  </div>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_err'])): ?>
  <div class="alert alert-danger my-3">
    <?= htmlspecialchars($_SESSION['flash_err']) ?>
    <?php unset($_SESSION['flash_err']); ?>
  </div>
<?php endif; ?>