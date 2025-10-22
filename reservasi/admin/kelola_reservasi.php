<?php
session_start();
require_once __DIR__ . "/../db.php";

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

// Fungsi aman untuk update/aksi reservasi
function updateStatus($db, $id, $status) {
    $stmt = $db->prepare("UPDATE transaksi SET status = :status WHERE id = :id");
    $stmt->bindValue(':status', $status, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
}

function hapusReservasi($db, $id) {
    $stmt = $db->prepare("DELETE FROM transaksi WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
}

// Tindakan admin berdasarkan parameter GET
if (isset($_GET['setuju'])) {
    updateStatus($db, intval($_GET['setuju']), 'paid');
    header("Location: kelola_reservasi.php");
    exit;
}

if (isset($_GET['tolak'])) {
    updateStatus($db, intval($_GET['tolak']), 'rejected');
    header("Location: kelola_reservasi.php");
    exit;
}

if (isset($_GET['hapus'])) {
    hapusReservasi($db, intval($_GET['hapus']));
    header("Location: kelola_reservasi.php");
    exit;
}

// Ambil semua data reservasi
$query = "
    SELECT 
        t.*, 
        u.username, 
        l.nama AS lapangan
    FROM transaksi t
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN lapangan l ON t.lapangan_id = l.id
    ORDER BY t.created_at DESC
";
$reservasi = $db->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Reservasi</title>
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
        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
            margin: 0 2px;
            display: inline-block;
        }
        .btn-setuju {
            background: #22c55e;
            color: white;
        }
        .btn-tolak {
            background: #ef4444;
            color: white;
        }
        .btn-hapus {
            background: #6b7280;
            color: white;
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
        .empty {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <h2>Kelola Reservasi</h2>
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
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $hasData = false;
        while ($r = $reservasi->fetchArray(SQLITE3_ASSOC)) { 
            $hasData = true;
        ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['username'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['lapangan'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['tanggal'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['jam_mulai'] ?? '-') ?> - <?= htmlspecialchars($r['jam_selesai'] ?? '-') ?></td>
            <td><?= number_format($r['jumlah'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td>
                <?php if ($r['status'] === 'pending') { ?>
                    <a class="btn btn-setuju" href="?setuju=<?= $r['id'] ?>">✔ Setujui</a>
                    <a class="btn btn-tolak" href="?tolak=<?= $r['id'] ?>">✖ Tolak</a>
                <?php } ?>
                <a class="btn btn-hapus" href="?hapus=<?= $r['id'] ?>" onclick="return confirm('Hapus reservasi ini?')">🗑 Hapus</a>
            </td>
        </tr>
        <?php } ?>

        <?php if (!$hasData) { ?>
        <tr><td colspan="8" class="empty">Belum ada data reservasi.</td></tr>
        <?php } ?>
    </table>
</body>
</html>
