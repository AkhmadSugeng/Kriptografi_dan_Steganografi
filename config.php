<?php
// Konfigurasi koneksi database dan kunci demonstrasi XOR.
// Ganti nilai ini sebelum digunakan di komputer/server lain.
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_mahasiswa_xor');
define('DB_USER', 'root');
define('DB_PASS', '');
// Kunci hanya untuk simulasi tugas. Jangan gunakan pola ini untuk data nyata.
define('XOR_SECRET_KEY', 'KunciRahasiaTugasKriptografi2026');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi.php dan pastikan MySQL sudah berjalan. Detail: ' . htmlspecialchars($e->getMessage()));
}
