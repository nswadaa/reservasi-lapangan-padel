<?php
session_start();

// Ambil data dari form dan session
$metode = $_POST['metode_bayar'] ?? null;
$transaksi_ids = $_SESSION['transaksi_ids'] ?? [];

// Validasi data input
if (empty($metode) || empty($transaksi_ids)) {
    die("Data pembayaran tidak lengkap.");
}

// Koneksi ke database
$db = new SQLite3('reservasidb.db');

// Update semua transaksi berdasarkan session
foreach ($transaksi_ids as $id) {
    $stmt = $db->prepare("
        UPDATE transaksi 
        SET metode_bayar = :metode, status = 'pending'
        WHERE id = :id
    ");
    if (!$stmt) {
        die("Gagal menyiapkan query: " . $db->lastErrorMsg());
    }

    $stmt->bindValue(':metode', $metode, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $result = $stmt->execute();

    if (!$result) {
        die("Gagal memperbarui data: " . $db->lastErrorMsg());
    }
}

// Ambil transaksi terakhir untuk ditampilkan
$last_id = end($transaksi_ids);
$stmt = $db->prepare("SELECT * FROM transaksi WHERE id = :id");
$stmt->bindValue(':id', $last_id, SQLITE3_INTEGER);
$result = $stmt->execute();
$data = $result->fetchArray(SQLITE3_ASSOC);

// Cek status transaksi
$status = $data['status'] ?? 'pending';

// Bersihkan session cart
unset($_SESSION['cart']);
unset($_SESSION['transaksi_ids']);
unset($_SESSION['transaksi_total']);
unset($_SESSION['transaksi_sudah_disimpan']);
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
            max-width: 500px;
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
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #d67272;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>✧･ﾟThank you for ordering･ﾟ✧</h2>

        <?php if ($status === 'approved'): ?>
            <p>Reservasi Anda sudah dikonfirmasi.<br>Silakan datang sesuai jadwal.</p>
            <a href="bukti_pembayaran.php?id=<?= htmlspecialchars($last_id) ?>" class="btn">Lihat Bukti Pembayaran</a>
        <?php else: ?>
            <p>Reservasi Anda sedang dikonfirmasi oleh admin.<br>Mohon menunggu beberapa saat.</p>
            <a href="bukti_pembayaran.php?id=<?= htmlspecialchars($last_id) ?>" class="btn">Lihat Status Pembayaran</a>
        <?php endif; ?>
    </div>
</body>
</html>
