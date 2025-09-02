<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'atasan') die("Akses ditolak");

$nama = $_POST['nama_tugas'];
$desc = $_POST['deskripsi'];
$pegawai_id = $_POST['pegawai_id'];
$deadline = $_POST['deadline'];
$link = $_POST['gdrive_link'];

$stmt = $pdo->prepare("INSERT INTO tasks (nama_tugas, deskripsi, pegawai_id, deadline, gdrive_link) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$nama, $desc, $pegawai_id, $deadline, $link]);
header("Location: dashboard.php");
?>