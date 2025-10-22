<?php
session_start();
require_once __DIR__ . "/../db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

// tambah jadwal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lapangan_id'])) {
    $lapangan_id = $_POST['lapangan_id'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $stmt = $db->prepare("INSERT INTO jadwal (lapangan_id, tanggal, jam_mulai, jam_selesai, status) 
                          VALUES (:lapangan_id,:tanggal,:jam_mulai,:jam_selesai,'kosong')");
    $stmt->bindValue(':lapangan_id',$lapangan_id,SQLITE3_INTEGER);
    $stmt->bindValue(':tanggal',$tanggal,SQLITE3_TEXT);
    $stmt->bindValue(':jam_mulai',$jam_mulai,SQLITE3_TEXT);
    $stmt->bindValue(':jam_selesai',$jam_selesai,SQLITE3_TEXT);
    $stmt->execute();
    header("Location: kelola_jadwal.php");
    exit;
}

// hapus jadwal
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $db->exec("DELETE FROM jadwal WHERE id=$id");
    header("Location: kelola_jadwal.php");
    exit;
}

// ambil data
$jadwal = $db->query("SELECT j.*, l.nama AS lapangan 
                      FROM jadwal j 
                      LEFT JOIN lapangan l ON j.lapangan_id=l.id 
                      ORDER BY j.tanggal DESC, j.jam_mulai ASC");
$lapangan = $db->query("SELECT * FROM lapangan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jadwal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f0;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #d63384;
        }
        h3 {
            color: #e75480;
        }
        a {
            text-decoration: none;
            color: white;
            background: #ff99cc;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }
        a:hover {
            background: #e75480;
        }
        form {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        select, input[type="date"], input[type="time"] {
            padding: 8px;
            margin: 5px 0;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #d63384;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #b2226e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background: #ffb6c1;
            color: white;
        }
        tr:nth-child(even) {
            background: #ffe6f0;
        }
        tr:hover {
            background: #ffccd5;
        }
    </style>
</head>
<body>
    <h2>📅 Kelola Jadwal</h2>
    <a href="dashboard.php">⬅ Kembali</a>

    <h3>Tambah Jadwal</h3>
    <form method="post">
        <label>Lapangan:</label>
        <select name="lapangan_id" required>
            <?php while($l=$lapangan->fetchArray(SQLITE3_ASSOC)){ ?>
                <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nama']) ?></option>
            <?php } ?>
        </select>
        <label>Tanggal:</label>
        <input type="date" name="tanggal" required>
        <label>Jam Mulai:</label>
        <input type="time" name="jam_mulai" required>
        <label>Jam Selesai:</label>
        <input type="time" name="jam_selesai" required>
        <br><br>
        <button type="submit">➕ Tambah</button>
    </form>

    <h3>Daftar Jadwal</h3>
    <table>
        <tr>
            <th>ID</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php while($j=$jadwal->fetchArray(SQLITE3_ASSOC)){ ?>
        <tr>
            <td><?= $j['id'] ?></td>
            <td><?= htmlspecialchars($j['lapangan']) ?></td>
            <td><?= htmlspecialchars($j['tanggal']) ?></td>
            <td><?= htmlspecialchars($j['jam_mulai']) ?> - <?= htmlspecialchars($j['jam_selesai']) ?></td>
            <td><?= htmlspecialchars($j['status']) ?></td>
            <td>
                <a href="?hapus=<?= $j['id'] ?>" style="background:#ff4d6d" onclick="return confirm('Hapus jadwal?')">🗑 Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
