<?php
require_once 'includes/functions.php'; require_login();if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;}verify_csrf();$id=(int)($_POST['id']??0);$stmt=$pdo->prepare('DELETE FROM mahasiswa WHERE id=?');$stmt->execute([$id]);flash('success','Data mahasiswa berhasil dihapus.');header('Location: index.php');exit;
