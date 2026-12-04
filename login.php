<?php
require_once 'includes/functions.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([trim($_POST['username'] ?? '')]); $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true); $_SESSION['user_id'] = $user['id']; $_SESSION['username'] = $user['username'];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
$pageTitle = 'Login · Sistem Pengelolaan Mahasiswa'; require 'includes/header.php';
?>
<div class="login-shell"><div class="login-card panel">
    <div class="eyebrow mb-2 fw-bold fs-5">Mahasiswa.ID</div>
    <h1 class="h3 fw-bold mb-2">Selamat datang</h1>
    <p class="muted mb-4">Masuk untuk mengelola data mahasiswa dengan aman.</p><?php if($error): ?>
        <div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required autofocus placeholder="Masukkan username"></div><div class="mb-4"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required placeholder="Masukkan password"></div><button class="btn btn-primary w-100 py-2 rounded-3 fw-bold">Masuk ke Dashboard </button></form><p class="footer-note text-center mt-4 mb-0">© <?= date('Y') ?> Sistem Pengelolaan Data Mahasiswa</p></div></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
