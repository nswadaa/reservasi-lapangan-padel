<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$tanggal_hari_ini = date("Y-m-d");

$query = "
    SELECT 
        t.id,
        u.username AS nama_user,
        l.nama AS nama_lapangan,
        t.tanggal,
        t.jam_mulai,
        t.jam_selesai,
        t.status
    FROM transaksi t
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN lapangan l ON t.lapangan_id = l.id
    WHERE t.tanggal = :tanggal
    ORDER BY t.jam_mulai ASC
";

$stmt = $db->prepare($query);
$stmt->bindValue(':tanggal', $tanggal_hari_ini, SQLITE3_TEXT);
$reservasi_hari_ini = $stmt->execute();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #ffe6f2;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #ff66b2;
      color: white;
      padding: 15px;
      font-size: 24px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header a {
      color: white;
      text-decoration: none;
      margin-left: 10px;
      font-size: 14px;
    }
    nav {
      background-color: #ff99cc;
      text-align: center;
      padding: 15px;
    }
    nav a {
      display: inline-block;
      background-color: #ffb6c1;
      color: black;
      padding: 10px 20px;
      margin: 5px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    nav a:hover {
      background-color: #ff66b2;
      color: white;
    }
    .container {
      padding: 30px;
      text-align: center;
    }
    .card {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 0 10px pink;
      padding: 20px;
      margin: 30px auto;
      width: 80%;
      text-align: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #ffb6c1;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #ffb6c1;
    }
    .total {
      margin-top: 10px;
      font-weight: bold;
      color: #e91e63;
    }
  </style>
</head>
<body>
  <header>
    🌸 Dashboard Admin
    <div>
      Halo, <b>admin</b> |
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <nav>
    <a href="kelola_user.php">👥 Kelola Users</a>
    <a href="kelola_lapangan.php">🏟️ Kelola Lapangan</a>
    <a href="kelola_jadwal.php">📅 Kelola Jadwal</a>
    <a href="kelola_reservasi.php">🧾 Kelola Reservasi</a>
    <a href="kelola_transaksi.php">💳 Kelola Transaksi</a>
    <a href="laporan.php">📊 Laporan</a>
  </nav>

  <div class="container">
    <div class="card">
      <h3 style="color:#e91e63;">📅 Reservasi Hari Ini (<?= htmlspecialchars($tanggal_hari_ini) ?>)</h3>
      <table>
        <thead>
          <tr>
            <th>Nama User</th>
            <th>Lapangan</th>
            <th>Jam</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $jumlah = 0;
          while ($row = $reservasi_hari_ini->fetchArray(SQLITE3_ASSOC)) :
              $jumlah++;
          ?>
            <tr>
              <td><?= $row['nama_user'] ?: '-' ?></td>
              <td><?= $row['nama_lapangan'] ?: '-' ?></td>
              <td><?= ($row['jam_mulai'] && $row['jam_selesai']) ? "{$row['jam_mulai']} - {$row['jam_selesai']}" : '-' ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
          <?php endwhile; ?>

          <?php if ($jumlah == 0): ?>
            <tr>
              <td colspan="4">Tidak ada reservasi hari ini.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div class="total">Total Reservasi Hari Ini: <?= $jumlah ?></div>
    </div>
  </div>
</body>
</html>
