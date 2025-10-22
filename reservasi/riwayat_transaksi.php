<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new SQLite3('reservasidb.db');
$user_id = $_SESSION['user_id'];

$hari_ini = date('Y-m-d');
$besok = date('Y-m-d', strtotime('+1 day'));

$stmt = $db->prepare("
    SELECT t.id, l.nama AS nama_lapangan, t.tanggal, t.status 
    FROM transaksi t 
    JOIN lapangan l ON t.lapangan_id = l.id
    WHERE t.user_id = :uid 
      AND (t.tanggal = :hari_ini OR t.tanggal = :besok)
    ORDER BY t.tanggal ASC, t.id DESC
");
$stmt->bindValue(':uid', $user_id, SQLITE3_INTEGER);
$stmt->bindValue(':hari_ini', $hari_ini, SQLITE3_TEXT);
$stmt->bindValue(':besok', $besok, SQLITE3_TEXT);
$result = $stmt->execute();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pemesanan (Hari Ini & Besok)</title>
<style>
body { font-family: Arial; background:#f5f5f5; padding:30px; }
h2 { text-align:center; color:#333; margin-bottom:20px; }
table { border-collapse: collapse; width: 100%; background:white; border-radius: 8px; overflow:hidden; }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align:left; }
th { background:#007bff; color:white; }
a.btn { background:#007bff; color:white; padding:6px 12px; border-radius:5px; text-decoration:none; }
a.btn:hover { background:#0056b3; }
.status { text-transform:capitalize; font-weight:bold; }
.pending { color:orange; }
.selesai { color:green; }
.batal { color:red; }
.empty { text-align:center; color:#888; padding:20px; }
</style>
</head>
<body>
<h2>Riwayat Pemesanan Hari Ini & Besok</h2>
<table>
<tr>
    <th>ID</th>
    <th>Lapangan</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
<?php 
$adaData = false;
while ($row = $result->fetchArray(SQLITE3_ASSOC)): 
    $adaData = true;
?>
<tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['nama_lapangan']) ?></td>
    <td><?= htmlspecialchars($row['tanggal']) ?></td>
    <td class="status <?= htmlspecialchars(strtolower($row['status'])) ?>">
        <?= htmlspecialchars($row['status']) ?>
    </td>
    <td>
        <a class="btn" href="bukti_pembayaran.php?id=<?= $row['id'] ?>">Lihat Detail</a>
    </td>

</tr>
<?php endwhile; ?>
<?php if (!$adaData): ?>
<tr>
    <td colspan="5" class="empty">Tidak ada pemesanan untuk hari ini atau besok.</td>
</tr>
<?php endif; ?>
</table>
<br>
<a href="index.php" class="btn">Kembali</a>
</body>
</html>
