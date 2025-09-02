<?php
session_start();
include 'config.php';
$id = $_GET['id'];

// Ambil task
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch();

if ($_SESSION['role'] == 'pegawai' && $task['pegawai_id'] != $_SESSION['user_id']) die("Akses ditolak");

// Jika atasan, tampilkan full form; jika pegawai, hanya status dan deskripsi
?>

<form action="update_task.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <?php if ($_SESSION['role'] == 'atasan'): ?>
        <input type="text" name="nama_tugas" value="<?php echo $task['nama_tugas']; ?>" required>
        <textarea name="deskripsi" required><?php echo $task['deskripsi']; ?></textarea>
        <!-- Dropdown pegawai lagi, seperti create -->
        <input type="date" name="deadline" value="<?php echo $task['deadline']; ?>" required>
        <input type="url" name="gdrive_link" value="<?php echo $task['gdrive_link']; ?>" required>
    <?php else: ?>
        <textarea name="deskripsi" required><?php echo $task['deskripsi']; ?></textarea>  <!-- Pegawai edit deskripsi tambahan -->
    <?php endif; ?>
    <select name="status" required>
        <option value="pending" <?php if($task['status']=='pending') echo 'selected'; ?>>Pending</option>
        <option value="in_progress" <?php if($task['status']=='in_progress') echo 'selected'; ?>>In Progress</option>
        <option value="done" <?php if($task['status']=='done') echo 'selected'; ?>>Done</option>
    </select>
    <button type="submit">Update</button>
</form>