<?php
session_start();

// Pastikan user sudah login dan cart tersedia
if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart'])) {
    header("Location: lapangan.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];
$db = new SQLite3('reservasidb.db');
$hargaPerSesi = 175000;

// Buat tabel transaksi jika belum ada
$db->exec("
    CREATE TABLE IF NOT EXISTS transaksi (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        lapangan_id INTEGER,
        tanggal TEXT,
        jam_mulai TEXT,
        jam_selesai TEXT,
        jumlah INTEGER,
        harga INTEGER,
        metode_bayar TEXT,
        status TEXT DEFAULT 'pending',
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )
");

// Hindari duplikasi transaksi saat refresh
if (!isset($_SESSION['transaksi_sudah_disimpan'])) {

    $total = 0;
    $transaksi_ids = [];

    foreach ($cart as &$item) {
        $jumlah_sesi = $item['jumlah_sesi'] ?? 1;
        $harga_total = $hargaPerSesi * $jumlah_sesi;

        // Hitung jam selesai otomatis
        $start = new DateTime($item['jam_mulai']);
        $end = clone $start;
        $end->modify("+{$jumlah_sesi} hour");
        $item['jam_selesai'] = $end->format("H:i");

        $item['harga'] = $harga_total;
        $total += $harga_total;

        // Simpan transaksi ke database
        $stmt = $db->prepare("
            INSERT INTO transaksi 
            (user_id, lapangan_id, tanggal, jam_mulai, jam_selesai, jumlah, harga, status) 
            VALUES (:user_id, :lapangan_id, :tanggal, :jam_mulai, :jam_selesai, :jumlah, :harga, 'pending')
        ");
        $stmt->bindValue(':user_id', $user_id, SQLITE3_INTEGER);
        $stmt->bindValue(':lapangan_id', $item['lapangan_id'], SQLITE3_INTEGER);
        $stmt->bindValue(':tanggal', $item['tanggal'], SQLITE3_TEXT);
        $stmt->bindValue(':jam_mulai', $item['jam_mulai'], SQLITE3_TEXT);
        $stmt->bindValue(':jam_selesai', $item['jam_selesai'], SQLITE3_TEXT);
        $stmt->bindValue(':jumlah', $jumlah_sesi, SQLITE3_INTEGER);
        $stmt->bindValue(':harga', $harga_total, SQLITE3_INTEGER);
        $stmt->execute();

        $transaksi_ids[] = $db->lastInsertRowID();
    }

    $_SESSION['transaksi_ids'] = $transaksi_ids;
    $_SESSION['transaksi_total'] = $total;
    $_SESSION['transaksi_sudah_disimpan'] = true;
} else {
    $transaksi_ids = $_SESSION['transaksi_ids'];
    $total = $_SESSION['transaksi_total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Metode Pembayaran</title>
<style>
body{font-family:Arial;margin:0;padding:20px;background:#fff;}
.container{max-width:900px;margin:auto;display:flex;gap:20px;flex-wrap:wrap;}
.box{background:#f2f2f2;padding:20px;border-radius:16px;flex:1;min-width:300px;}
h2,h3{margin-top:0;}
.jadwal-item{background:#e0e0e0;padding:10px 15px;border-radius:10px;margin-bottom:10px;}
.row{display:flex;justify-content:space-between;margin:5px 0;}
.btn-pay{background:#f44336;color:white;padding:15px;border:none;border-radius:8px;width:100%;font-size:16px;cursor:pointer;}
.btn-pay:hover{background:#d32f2f;}
.radio{margin-bottom:12px;}
.radio input{margin-right:8px;}
.rekening,.ewallet{background:#fff;border:1px solid #ccc;padding:10px;border-radius:8px;font-size:14px;margin-bottom:10px;}
.hidden{display:none;}
.total{font-weight:bold;}
</style>
</head>
<body>
<h1 style="text-align:center;margin:30px 0;">Metode Pembayaran</h1>
<div class="container">

    <!-- Kolom kiri -->
    <div class="box" style="flex:2;">
        <h2>Pesananmu</h2>
        <?php foreach($cart as $item): ?>
            <div class="jadwal-item">
                <?= date("D, d M Y", strtotime($item['tanggal'])) ?> :
                <?= htmlspecialchars($item['jam_mulai']) ?> - <?= htmlspecialchars($item['jam_selesai']) ?><br>
                Jumlah Sesi: <?= htmlspecialchars($item['jumlah_sesi']) ?><br>
                Rp<?= number_format($item['harga'],0,',','.') ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Kolom kanan -->
    <div class="box" style="flex:1;">
        <h3>Rincian Biaya</h3>
        <div class="row"><span>Biaya Sewa</span><span>Rp<?= number_format($total,0,',','.') ?></span></div>
        <div class="row"><span>Biaya Admin</span><span>Rp2.500</span></div>
        <div class="row total"><span>Total Bayar</span><span>Rp<?= number_format($total + 2500,0,',','.') ?></span></div>

        <h3 style="margin-top:25px;">Pilih Metode Pembayaran</h3>
        <form method="post" action="konfirmasi.php" id="paymentForm">
        <div class="radio">
            <input type="radio" name="metode_bayar" value="BCA" required> BCA
        </div>
        <div id="bca" class="rekening hidden">
            <strong>No. Rekening BCA:</strong> 1234567890<br>
            <strong>Atas Nama:</strong> PT Lapangan Padel Indonesia
        </div>

        <div class="radio">
            <input type="radio" name="metode_bayar" value="BRI"> BRI
        </div>
        <div id="bri" class="rekening hidden">
            <strong>No. Rekening BRI:</strong> 9876543210<br>
            <strong>Atas Nama:</strong> PT Lapangan Padel Indonesia
        </div>

        <div class="radio">
            <input type="radio" name="metode_bayar" value="ShopeePay"> ShopeePay
        </div>
        <div id="shopee" class="ewallet hidden">
            <strong>No. ShopeePay:</strong> 0812-3456-7890<br>
            <strong>Nama Akun:</strong> Lapangan Padel ID
        </div>

        <?php foreach ($transaksi_ids as $tid): ?>
        <input type="hidden" name="transaksi_ids[]" value="<?= $tid ?>">
        <?php endforeach; ?>

        <button type="submit" class="btn-pay">Lakukan Pembayaran</button>
        </form>

        <div style="margin-top:15px;font-size:12px;color:#555;">
            <strong>Kebijakan Reschedule & Pembatalan</strong><br>
            Silakan hubungi admin untuk reschedule atau pembatalan jadwal.
        </div>
    </div>
</div>

<script>
const radios = document.querySelectorAll('input[name="metode_bayar"]');
const bca = document.getElementById('bca');
const bri = document.getElementById('bri');
const shopee = document.getElementById('shopee');

radios.forEach(r => {
    r.addEventListener('change', () => {
        [bca, bri, shopee].forEach(div => div.classList.add('hidden'));
        if (r.value === 'BCA') bca.classList.remove('hidden');
        if (r.value === 'BRI') bri.classList.remove('hidden');
        if (r.value === 'ShopeePay') shopee.classList.remove('hidden');
    });
});
</script>
</body>
</html>
