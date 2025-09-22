<?php require_once __DIR__ . '/../inc/auth.php'; ?>
<!doctype html>
<html lang="th">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Parking</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
  <div id="toast" class="toast" role="status" aria-live="polite"></div>
  <header class="container" style="display:flex;justify-content:space-between;align-items:center;gap:16px">
    <a href="index.php" class="btn" style="background:transparent;border:1px solid #2a3146">🚗 Parking</a>
    <nav style="display:flex;gap:12px;align-items:center">
      <a href="lots.php">แผนที่ที่จอด</a>
      <a href="history.php">ประวัติ</a>
      <a href="contme.html">Contact Me</a>
      <?php if (current_user() && (current_user()['role'] ?? '') === 'admin'): ?>
        <a href="admin/index.php">Admin</a>
      <?php endif; ?>
      <?php if (!current_user()): ?>
        <a href="login.php" class="btn">เข้าสู่ระบบ</a>
      <?php else: ?>
        <span>สวัสดี, <?= h(current_user()['name'] ?? '') ?></span>
        <a href="logout.php" class="btn" style="background:#333">ออก</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="container">

  