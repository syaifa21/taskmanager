<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Ambil daftar pegawai untuk dropdown
$pegawai_stmt = $pdo->query("SELECT id, nama FROM users WHERE role = 'pegawai'");
$pegawais = $pegawai_stmt->fetchAll();

// Ambil tasks
if ($role == 'atasan') {
    $tasks_stmt = $pdo->query("SELECT t.*, u.nama as pegawai_nama FROM tasks t JOIN users u ON t.pegawai_id = u.id");
} else {
    $tasks_stmt = $pdo->prepare("SELECT * FROM tasks WHERE pegawai_id = ?");
    $tasks_stmt->execute([$user_id]);
}
$tasks = $tasks_stmt->fetchAll();
?>

<!-- HTML Dashboard -->
<h1>Dashboard <?php echo ucfirst($role); ?></h1>
<a href="logout.php">Logout</a>
<?php if ($role == 'atasan'): ?>
    <!-- Form Create Tugas -->
    <form action="create_task.php" method="POST">
        <input type="text" name="nama_tugas" placeholder="Nama Tugas" required>
        <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>
        <select name="pegawai_id" required>
            <option value="">Pilih Pegawai</option>
            <?php foreach ($pegawais as $p): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo $p['nama']; ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="deadline" required>
        <input type="url" name="gdrive_link" placeholder="Link GDrive" required>
        <button type="submit">Tambah Tugas</button>
    </form>
<?php endif; ?>

<!-- Tabel Tasks -->
<table border="1">
    <tr>
        <th>Nama Tugas</th>
        <th>Deskripsi</th>
        <th>Pegawai</th>
        <th>Deadline</th>
        <th>GDrive Link</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?php echo $task['nama_tugas']; ?></td>
            <td><?php echo $task['deskripsi']; ?></td>
            <td><?php echo isset($task['pegawai_nama']) ? $task['pegawai_nama'] : $task['pegawai_id']; ?></td>
            <td><?php echo $task['deadline']; ?></td>
            <td><a href="<?php echo $task['gdrive_link']; ?>">Link</a></td>
            <td><?php echo $task['status']; ?></td>
            <td>
                <?php if ($role == 'atasan'): ?>
                    <a href="edit_task.php?id=<?php echo $task['id']; ?>">Edit</a>
                    <a href="delete_task.php?id=<?php echo $task['id']; ?>" onclick="return confirm('Yakin hapus?');">Delete</a>
                <?php elseif ($role == 'pegawai'): ?>
                    <a href="edit_task.php?id=<?php echo $task['id']; ?>">Edit</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>