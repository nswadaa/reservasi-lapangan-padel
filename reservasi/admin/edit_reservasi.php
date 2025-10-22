<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'] ?? 0;
$reservasi = $db->querySingle("SELECT * FROM reservasi WHERE id = $id", true);

if (!$reservasi) die("Reservasi tidak ditemukan!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $status = $_POST['status'];

    $stmt = $db->prepare("UPDATE reservasi SET tanggal=:tanggal, jam_mulai=:mulai, jam_selesai=:selesai, status=:status WHERE id=:id");
    $stmt->bindValue(':tanggal', $tanggal, SQLITE3_TEXT);
    $stmt->bindValue(':mulai', $jam_mulai, SQLITE3_TEXT);
    $stmt->bindValue(':selesai', $jam_selesai, SQLITE3_TEXT);
    $stmt->bindValue(':status', $status, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Reservasi</title></head>
<body>
    <h2>Edit Reservasi</h2>
    <form method="post">
        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= $reservasi['tanggal'] ?>" required><br><br>
        <label>Jam Mulai:</label>
        <input type="time" name="jam_mulai" value="<?= $reservasi['jam_mulai'] ?>" required><br><br>
        <label>Jam Selesai:</label>
        <input type="time" name="jam_selesai" value="<?= $reservasi['jam_selesai'] ?>" required><br><br>
        <label>Status:</label>
        <select name="status">
            <option value="pending" <?= $reservasi['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="confirmed" <?= $reservasi['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
            <option value="canceled" <?= $reservasi['status']=='canceled'?'selected':'' ?>>Canceled</option>
        </select><br><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
