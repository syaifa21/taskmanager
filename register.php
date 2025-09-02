<?php
session_start();
include 'config.php';

// Batasi akses hanya untuk atasan (opsional, hapus if jika semua boleh register)
if (isset($_SESSION['role']) && $_SESSION['role'] != 'atasan') {
    die("Akses ditolak. Hanya atasan yang bisa mendaftarkan pengguna.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pengguna</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input, select, button { padding: 10px; font-size: 16px; }
        button { background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Registrasi Pengguna Baru</h1>
    <form action="register_process.php" method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Pilih Role</option>
            <option value="atasan">Atasan</option>
            <option value="pegawai">Pegawai</option>
        </select>
        <button type="submit">Daftar</button>
    </form>
    <p><a href="index.php">Kembali ke Beranda</a></p>
</body>
</html>