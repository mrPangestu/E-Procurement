<?php
$host = 'localhost';
$dbname = 'eprocurement';
$port = '3307';
$username = 'root';
$password = '';  // Kosongkan untuk XAMPP default

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;port=$port;charset=utf8",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cek apakah session sudah aktif
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
define('BASE_URL', '/eprocurement/');
?>