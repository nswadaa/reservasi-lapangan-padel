<?php
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Pastikan parameter id ada
if (!isset($_GET['id'])) {
    die("ID transaksi tidak ditemukan.");
}

$transaksi_id = (int) $_GET['id'];

// Koneksi database
$db = new SQLite3('reservasidb.db');

// Kita pilih kolom yang memang ada: metode_bayar dan bukti
$stmt = $db->prepare("
    SELECT 
        t.id, 
        t.user_id, 
        t.metode_bayar, 
        t.status, 
        t.bukti, 
        t.harga, 
        t.tanggal, 
        t.jam_mulai, 
        t.jam_selesai,
        l.nama AS nama_lapangan
    FROM transaksi t
    JOIN lapangan l ON t.lapangan_id = l.id
    WHERE t.id = :id AND t.user_id = :user_id
");
if ($stmt === false) {
    // Debug singkat kalau prepare gagal (opsional)
    $err = $db->lastErrorMsg();
    die("Gagal menyiapkan query: " . htmlspecialchars($err));
}

$stmt->bindValue(':id', $transaksi_id, SQLITE3_INTEGER);
$stmt->bindValue(':user_id', $user_id, SQLITE3_INTEGER);
$result = $stmt->execute();

$dataUtama = $result->fetchArray(SQLITE3_ASSOC);

// Cek apakah data ditemukan
if (!$dataUtama) {
    die("Transaksi tidak ditemukan atau bukan milik akun ini.");
}

// Hitung total bayar
$total = (int)($dataUtama['harga'] ?? 0) + 2500; // admin fee Rp2.500

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Bukti Pembayaran Reservasi Lapangan Padel</title>
<style>
    body { font-family: Arial, sans-serif; background: url('Padelcourt.jpeg') no-repeat center center/cover; margin: 0; padding: 0; display:flex; justify-content:center; align-items:center; min-height:100vh; }
    .receipt-box { background: rgba(255,255,255,0.95); padding:30px 40px; border-radius:15px; box-shadow:0 6px 15px rgba(0,0,0,0.2); max-width:700px; text-align:center; }
    h2 { margin-bottom:25px; color:#e48a8a; }
    table { width:100%; margin-bottom:25px; border-collapse:collapse; }
    table th, table td { padding:10px; border-bottom:1px solid #ddd; text-align:left; }
    .total { font-weight:bold; font-size:18px; color:#d9534f; }
    .btn { display:inline-block; padding:12px 25px; border-radius:25px; background:#e48a8a; color:#000; font-weight:bold; text-decoration:none; font-size:16px; transition:background 0.3s; margin-top:20px; }
    .btn:hover { background:#d67272; }
    .bukti-img { max-width:100%; border-radius:12px; margin-top:15px; border:1px solid #ccc; }
</style>
</head>
<body>
    <div class="receipt-box">
        <h2>Bukti Pembayaran Reservasi</h2>

        <table>
            <tr><th>Nomor Transaksi</th><td><?= htmlspecialchars($dataUtama['id']) ?></td></tr>
            <tr><th>Nama Lapangan</th><td><?= htmlspecialchars($dataUtama['nama_lapangan']) ?></td></tr>
            <tr><th>Tanggal Main</th><td><?= htmlspecialchars($dataUtama['tanggal']) ?></td></tr>
            <tr><th>Jam Main</th><td><?= htmlspecialchars($dataUtama['jam_mulai']) ?> - <?= htmlspecialchars($dataUtama['jam_selesai']) ?></td></tr>
            <tr><th>Harga</th><td>Rp <?= number_format((int)$dataUtama['harga'], 0, ',', '.') ?></td></tr>
            <tr class="total"><th>Total Bayar (termasuk admin Rp2.500)</th><td>Rp <?= number_format($total, 0, ',', '.') ?></td></tr>
            <tr><th>Metode Pembayaran</th><td><?= htmlspecialchars($dataUtama['metode_bayar'] ?? '-') ?></td></tr>
            <tr><th>Status</th><td><?= htmlspecialchars($dataUtama['status'] ?? 'Menunggu Konfirmasi') ?></td></tr>
        </table>

        <?php 
        // Tampilkan gambar bukti bila kolom bukti ada dan file ada
        $buktiPath = $dataUtama['bukti'] ?? '';
        if (!empty($buktiPath) && file_exists($buktiPath)): ?>
            <h3>Bukti Pembayaran:</h3>
            <img src="<?= htmlspecialchars($buktiPath) ?>" alt="Bukti Pembayaran" class="bukti-img">
            <p><em>Dibayarkan melalui <?= htmlspecialchars($dataUtama['metode_bayar'] ?? '-') ?></em></p>
        <?php else: ?>
            <p><em>Kalau status kamu sudah Paid, jangan lupa screenshot sebagai bukti ya 📸</br>

Kalau masih Pending, sabar dulu ya! Tunggu konfirmasi dari admin dan cek lagi di dashboard atau riwayat transaksi nanti 🙏</em></p>
        <?php endif; ?>

        <a href="index.php" class="btn">Kembali ke Dashboard</a>
    </div>
</body>
</html>
