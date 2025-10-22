<?php
session_start();
require_once __DIR__ . "/../db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

// tambah lapangan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama'])) {
    $nama = $_POST['nama'];
    $tipe = $_POST['tipe'];
    $lokasi = $_POST['lokasi'];
    $kategori = $_POST['kategori'];

    // upload foto
    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "../images/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $foto = $targetDir . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }

    $stmt = $db->prepare("INSERT INTO lapangan (nama, tipe, lokasi, kategori, foto) VALUES (:nama,:tipe,:lokasi,:kategori,:foto)");
    $stmt->bindValue(':nama', $nama, SQLITE3_TEXT);
    $stmt->bindValue(':tipe', $tipe, SQLITE3_TEXT);
    $stmt->bindValue(':lokasi', $lokasi, SQLITE3_TEXT);
    $stmt->bindValue(':kategori', $kategori, SQLITE3_TEXT);
    $stmt->bindValue(':foto', $foto, SQLITE3_TEXT);
    $stmt->execute();

    header("Location: kelola_lapangan.php");
    exit;
}

// hapus lapangan
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $db->exec("DELETE FROM lapangan WHERE id=$id");
    header("Location: kelola_lapangan.php");
    exit;
}

// ambil data lapangan
$lapangan = $db->query("SELECT * FROM lapangan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Lapangan</title>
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
        input[type="text"], input[type="file"] {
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
        img {
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <h2>💖 Kelola Lapangan 💖</h2>
    <a href="dashboard.php">⬅ Kembali</a>

    <h3>Tambah Lapangan</h3>
    <form method="post" enctype="multipart/form-data">
        <label>Nama:</label>
        <input type="text" name="nama" required>
        <label>Tipe:</label>
        <input type="text" name="tipe">
        <label>Lokasi:</label>
        <input type="text" name="lokasi">
        <label>Kategori:</label>
        <input type="text" name="kategori">
        <label>Foto:</label>
        <input type="file" name="foto">
        <br><br>
        <button type="submit">➕ Tambah</button>
    </form>

    <h3>Daftar Lapangan</h3>
    <table>
        <tr>
            <th>ID</th><th>Nama</th><th>Tipe</th><th>Lokasi</th><th>Kategori</th><th>Foto</th><th>Aksi</th>
        </tr>
        <?php while($l=$lapangan->fetchArray(SQLITE3_ASSOC)){ ?>
        <tr>
            <td><?= $l['id'] ?></td>
            <td><?= htmlspecialchars($l['nama']) ?></td>
            <td><?= htmlspecialchars($l['tipe']) ?></td>
            <td><?= htmlspecialchars($l['lokasi']) ?></td>
            <td><?= htmlspecialchars($l['kategori']) ?></td>
            <td>
                <?php if($l['foto']){ ?>
                    <img src="<?= $l['foto'] ?>" width="100">
                <?php } ?>
            </td>
            <td>
                <a href="?hapus=<?= $l['id'] ?>" style="background:#ff4d6d" onclick="return confirm('Hapus lapangan ini?')">🗑 Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
