<?php
session_start();
require_once __DIR__ . "/../db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

// ✅ Konfirmasi transaksi → ubah ke "diterima"
if (isset($_GET['konfirmasi'])) {
    $id = intval($_GET['konfirmasi']);
    $stmt = $db->prepare("UPDATE transaksi SET status='diterima' WHERE id=:id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: kelola_transaksi.php");
    exit;
}

// ❌ Tolak transaksi → ubah ke "ditolak"
if (isset($_GET['tolak'])) {
    $id = intval($_GET['tolak']);
    $stmt = $db->prepare("UPDATE transaksi SET status='ditolak' WHERE id=:id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: kelola_transaksi.php");
    exit;
}

// 🗑 Hapus transaksi
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $db->prepare("DELETE FROM transaksi WHERE id=:id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: kelola_transaksi.php");
    exit;
}

// ✅ Ambil data transaksi
$query = "
    SELECT t.*, u.username, l.nama AS lapangan 
    FROM transaksi t
    LEFT JOIN users u ON t.user_id=u.id
    LEFT JOIN lapangan l ON t.lapangan_id=l.id
    ORDER BY t.created_at DESC
";
$result = $db->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4faff;
        }
        h2 {
            color: #1e3a8a;
        }
        a {
            text-decoration: none;
            color: #2563eb;
        }
        a:hover {
            text-decoration: underline;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #2563eb;
            color: white;
        }
        tr:nth-child(even) {
            background: #f1f5f9;
        }
        .status-menunggu { color: orange; font-weight: bold; }
        .status-diterima { color: green; font-weight: bold; }
        .status-ditolak { color: red; font-weight: bold; }
        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
            margin: 0 2px;
        }
        .btn-konfirmasi { background: #22c55e; color: white; }
        .btn-tolak { background: #ef4444; color: white; }
        .btn-hapus { background: #6b7280; color: white; }
    </style>
</head>
<body>
    <h2>Kelola Transaksi</h2>
    <a href="dashboard.php">⬅ Kembali</a>
    <br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Lapangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $result->fetchArray(SQLITE3_ASSOC)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['lapangan']) ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= $row['jam_mulai'] ?> - <?= $row['jam_selesai'] ?></td>
            <td><?= $row['jumlah'] ?> sesi</td>
            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
            <td class="status-<?= $row['status'] ?>">
                <?= ucfirst($row['status']) ?>
            </td>
            <td>
                <?php if ($row['status'] == 'menunggu') { ?>
                    <a class="btn btn-konfirmasi" href="?konfirmasi=<?= $row['id'] ?>">✔ Konfirmasi</a>
                    <a class="btn btn-tolak" href="?tolak=<?= $row['id'] ?>" onclick="return confirm('Yakin tolak transaksi ini?')">✖ Tolak</a>
                <?php } ?>
                <a class="btn btn-hapus" href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus transaksi ini?')">🗑 Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
