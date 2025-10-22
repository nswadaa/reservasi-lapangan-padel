<?php
session_start();
require_once __DIR__ . "/../db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

// Cek apakah kolom "metode" ada di tabel transaksi
$hasMetode = false;
$checkCols = $db->query("PRAGMA table_info(transaksi)");
while ($col = $checkCols->fetchArray(SQLITE3_ASSOC)) {
    if (strtolower($col['name']) === 'metode') {
        $hasMetode = true;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sistem</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4faff;
        }
        h2 { color: #1e3a8a; }
        h3 { margin-top: 25px; color: #2563eb; }
        a { text-decoration: none; color: #2563eb; }
        a:hover { text-decoration: underline; }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            margin-top: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #2563eb;
            color: white;
        }
        tr:nth-child(even) { background: #f1f5f9; }
        .status-pending { color: orange; font-weight: bold; }
        .status-selesai, .status-diterima { color: green; font-weight: bold; }
        .status-gagal, .status-ditolak { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Laporan Sistem</h2>
    <a href="dashboard.php">⬅ Kembali</a>

    <h3>Laporan Users</h3>
    <table>
        <tr><th>ID</th><th>Username</th></tr>
        <?php
        $users = $db->query("SELECT * FROM users");
        while ($u = $users->fetchArray(SQLITE3_ASSOC)) {
            echo "<tr>
                <td>{$u['id']}</td>
                <td>" . htmlspecialchars($u['username']) . "</td>
            </tr>";
        }
        ?>
    </table>

    <h3>Laporan Transaksi</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Lapangan</th>
            <th>harga</th>
            <?php if ($hasMetode) echo "<th>Metode</th>"; ?>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
        <?php
        // Buat query dinamis tergantung apakah kolom metode ada
        $query = "
            SELECT 
                t.id, 
                u.username, 
                COALESCE(l.nama, '-') AS lapangan, 
                t.harga, 
                " . ($hasMetode ? "t.metode," : "") . "
                t.status, 
                t.created_at
            FROM transaksi t
            LEFT JOIN users u ON t.user_id = u.id
            LEFT JOIN lapangan l ON t.lapangan_id = l.id
            ORDER BY t.created_at DESC
        ";

        $transaksi = $db->query($query);
        while ($t = $transaksi->fetchArray(SQLITE3_ASSOC)) {
            $statusClass = "status-" . strtolower($t['status']);
            echo "<tr>
                <td>{$t['id']}</td>
                <td>" . htmlspecialchars($t['username']) . "</td>
                <td>" . htmlspecialchars($t['lapangan']) . "</td>
                <td>Rp " . number_format($t['harga'], 0, ',', '.') . "</td>";
            if ($hasMetode) echo "<td>" . htmlspecialchars($t['metode'] ?? '-') . "</td>";
            echo "<td class='$statusClass'>" . ucfirst($t['status']) . "</td>
                <td>{$t['created_at']}</td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
