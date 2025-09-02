<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'atasan') die("Akses ditolak");

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->execute([$id]);
header("Location: dashboard.php");
?>