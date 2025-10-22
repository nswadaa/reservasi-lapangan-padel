<?php
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data cart dari POST
$cartData = $_POST['cartData'] ?? null;
if (!$cartData) {
    // Jika tidak ada data dikirim, coba ambil dari session
    if (!isset($_SESSION['cart'])) {
        header("Location: lapangan.php");
        exit;
    }
    $cart = $_SESSION['cart'];
} else {
    $cart = json_decode($cartData, true);
    // Validasi isi cart
    if (!is_array($cart) || count($cart) === 0) {
        header("Location: lapangan.php");
        exit;
    }
    // Simpan ke session agar bisa diakses di pembayaran.php
    $_SESSION['cart'] = $cart;
}

// Hitung total biaya
$total = array_sum(array_column($cart, 'harga'));
$jumlah_sesi = count($cart);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout | PlayPadel!</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .box {
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            flex: 1;
            min-width: 280px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2, h3 { margin-top:0; }
        .jadwal-item {
            background:#e0e0e0;
            padding:12px 16px;
            border-radius:12px;
            margin-bottom:10px;
            font-size: 14px;
        }
        .summary {
            border:1px solid #ddd;
            padding:15px;
            border-radius:12px;
            background:#f5f5f5;
        }
        .summary .row { 
            display:flex; 
            justify-content:space-between; 
            margin:6px 0; 
            font-size:14px; 
        }
        .summary .row.total { font-weight:bold; }
        .btn-pay {
            background:#f44336;
            color:white;
            padding:12px;
            border:none;
            border-radius:8px;
            width:100%;
            font-size:16px;
            cursor:pointer;
            margin-top:12px;
        }
        .btn-pay:hover { background:#d32f2f; }
        label { font-size:14px; display:block; margin-top:10px; margin-bottom:4px; }
        input[type="number"] {
            width:60px;
            padding:6px;
            border-radius:6px;
            border:1px solid #ccc;
        }
        .radio-group { margin:10px 0; }
    </style>
</head>
<body>
<div class="container">
    <!-- Daftar Jadwal -->
    <div class="box" style="flex:2;">
        <h2>Checkout PlayPadel!</h2>
        <?php foreach ($cart as $item): ?>
            <div class="jadwal-item">
                <?= date("D, d M Y", strtotime($item['tanggal'])) ?> :
                <?= htmlspecialchars($item['jam_mulai']) ?> - <?= htmlspecialchars($item['jam_selesai']) ?><br>
                Rp<?= number_format($item['harga'],0,',','.') ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Rincian dan Pembayaran -->
    <div class="box" style="flex:1;">
        <h3>Rincian Biaya</h3>
        <div class="summary">
            <div class="row"><span>Biaya Sewa</span><span>Rp<?= number_format($total,0,',','.') ?></span></div>
            <div class="row total"><span>Total Bayar</span><span>Rp<?= number_format($total,0,',','.') ?></span></div>
        </div>

        <!-- Kirim ke pembayaran -->
        <form method="post" action="pembayaran.php">
            <div class="radio-group">
                <label>
                    <input type="radio" name="metode_bayar" value="lunas" checked>
                    Bayar Lunas Rp<?= number_format($total,0,',','.') ?>
                </label>
            </div>

            <label>Jumlah Sesi</label>
            <input type="number" name="jumlah_sesi" value="<?= $jumlah_sesi ?>" readonly>

            <button type="submit" class="btn-pay">Lanjutkan ke Pembayaran</button>
        </form>

        <div style="margin-top:15px; font-size:12px; color:#555;">
            <strong>Kebijakan Reschedule & Pembatalan</strong><br>
            Silakan hubungi admin untuk reschedule atau pembatalan.
        </div>
    </div>
</div>
</body>
</html>
