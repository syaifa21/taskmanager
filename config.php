<?php
$host = 'localhost';
$db = 'bleauwor_taskmanager';
$user = 'bleauwor_aleee';
$pass = 'aleee210103!';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>