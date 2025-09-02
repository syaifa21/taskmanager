<?php
session_start();
include 'config.php';
$id = $_POST['id'];

// Ambil task untuk cek ownership
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch();

if ($_SESSION['role'] == 'pegawai' && $task['pegawai_id'] != $_SESSION['user_id']) die("Akses ditolak");

if ($_SESSION['role'] == 'atasan') {
    $nama = $_POST['nama_tugas'];
    $desc = $_POST['deskripsi'];
    $deadline = $_POST['deadline'];
    $link = $_POST['gdrive_link'];
    $status = $_POST['status'];
    $update_stmt = $pdo->prepare("UPDATE tasks SET nama_tugas=?, deskripsi=?, deadline=?, gdrive_link=?, status=? WHERE id=?");
    $update_stmt->execute([$nama, $desc, $deadline, $link, $status, $id]);
} else {
    $desc = $_POST['deskripsi'];
    $status = $_POST['status'];
    $update_stmt = $pdo->prepare("UPDATE tasks SET deskripsi=?, status=? WHERE id=?");
    $update_stmt->execute([$desc, $status, $id]);
}
header("Location: dashboard.php");
?>