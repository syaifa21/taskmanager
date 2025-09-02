<?php
session_start();
include 'config.php';

// Batasi akses hanya untuk atasan (opsional, hapus if jika semua boleh register)
if (isset($_SESSION['role']) && $_SESSION['role'] != 'atasan') {
    die("Akses ditolak. Hanya atasan yang bisa mendaftarkan pengguna.");
}

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
$role = $_POST['role'];

// Cek apakah username sudah ada
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo "Username sudah digunakan!";
    exit;
}

// Insert pengguna baru
$stmt = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
$stmt->execute([$nama, $username, $password, $role]);

// Redirect ke index
header("Location: index.php");
exit;
?>