<?php
session_start();

// Ambil data dari form pembayaran
$metode = $_POST['metode_bayar'] ?? null;
$transaksi_ids = $_SESSION['transaksi_ids'] ?? [];
if (empty($transaksi_ids)) {
    die("Data transaksi tidak ditemukan.");
}

// Koneksi ke database
$db = new SQLite3('reservasidb.db');

// Update semua transaksi
foreach ($transaksi_ids as $id) {
    $stmt = $db->prepare("
        UPDATE transaksi 
        SET metode = :metode, status = 'menunggu konfirmasi' 
        WHERE id = :id
    ");
    $stmt->bindValue(':metode', $metode, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
}

// Ambil transaksi terakhir untuk ditampilkan
$last_id = end($transaksi_ids);
$stmt = $db->prepare("SELECT * FROM transaksi WHERE id = :id");
$stmt->bindValue(':id', $last_id, SQLITE3_INTEGER);
$result = $stmt->execute();
$data = $result->fetchArray(SQLITE3_ASSOC);

$status = $data['status'] ?? 'menunggu konfirmasi';
$bukti  = $data['bukti'] ?? null;

// Bersihkan keranjang setelah transaksi
unset($_SESSION['cart']);
unset($_SESSION['transaksi_ids']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('Padelcourt.jpeg') no-repeat center center/cover;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: rgba(255, 192, 203, 0.9);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 550px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h2 {
            font-size: 26px;
            margin-bottom: 10px;
        }
        p {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 25px;
            border: none;
            background: #e48a8a;
            color: #000;
            font-weight: bold;
            font-size: 16px;
            margin: 10px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            background: #d67272;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>✧･ﾟThank you for ordering･ﾟ✧</h2>

        <?php if ($status === "approved") : ?>
            <p>Konfirmasi telah disetujui.<br>
            Datang sesuai jadwal yang dipesan, dengan tetap mematuhi ketentuan lapangan.</p>
            <a href="bukti_pembayaran.php?id=<?= urlencode($last_id) ?>" class="btn">Lihat Bukti Pembayaran</a>
        <?php else: ?>
            <p>Reservasi Anda sedang dikonfirmasi oleh admin.<br>
            Mohon menunggu beberapa saat.</p>

            <?php if ($bukti): ?>
                <a href="bukti_pembayaran.php?id=<?= urlencode($last_id) ?>" class="btn">Lihat Bukti Pembayaran</a>
            <?php else: ?>
                <button class="btn" disabled>Bukti Belum Tersedia</button>
            <?php endif; ?>
        <?php endif; ?>

        <a href="index.php" class="btn">Kembali ke Dashboard</a>
    </div>
</body>
</html>
