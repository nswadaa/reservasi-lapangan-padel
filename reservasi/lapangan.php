<?php 
include "db.php"; 

// mulai session kalau belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// fungsi cek login user
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PlayPadel</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background: url('padel.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: #f0f0f0;  
            color: #333;
        }
        header { 
            background: rgba(0,0,0,0.6); 
            color: #fff; 
            padding: 15px; 
            text-align: center; 
            position: relative;
            z-index: 20;
        }
        .container { 
            display: flex; 
            padding: 20px; 
            position: relative;
            z-index: 10;
        }
        .box, .right { 
            flex: 1; 
            background: rgba(255, 230, 230, 0.3); 
            backdrop-filter: blur(10px);          
            -webkit-backdrop-filter: blur(10px);  
            margin: 10px; 
            padding: 20px; 
            border-radius: 10px; 
        }
        ul { line-height: 1.8; }
        .harga { 
            background: rgba(255, 220, 220, 0.3); 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 15px; 
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .btn { 
            background: #444; 
            color: white; 
            padding: 10px 15px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }
        .btn:hover { background: #666; }
        nav { 
            position: absolute; 
            top: 20px; 
            right: 20px; 
            z-index: 30;
        }
        nav a { 
            text-decoration: none; 
            padding: 8px 12px; 
            background:#444; 
            color:white; 
            border-radius:6px; 
            margin-left: 5px; 
            display: inline-block;
        }
    </style>
</head>
<body>
<header>
    <h1>Selamat Datang di PlayPadel!</h1>
    <nav>
    <?php if (isLoggedIn()): ?>
        <span style="color:#fff; background:#4CAF50; padding:8px 12px; border-radius:6px; margin-left:5px; display:inline-block; font-weight:bold; user-select:none;">
            ✅ Login sebagai User #<?= htmlspecialchars($_SESSION['user_id']) ?>
        </span>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="daftar.php">Daftar</a>
        <a href="login.php">Login</a>
    <?php endif; ?>
    </nav>
</header>

<div class="container">
    <div class="box">
        <h2>Aturan</h2>
        <ul>
            <li>Hadir 15 menit sebelum jadwal main.</li>
            <li>Masuk & keluar sesuai waktu booking.</li>
            <li>H-7 tidak bisa refund / reschedule.</li>
            <li>Tunjukkan bukti pemesanan ke petugas.</li>
            <li>Dilarang merokok di dalam lapangan.</li>
            <li>Gunakan sepatu sesuai aturan.</li>
            <li>Kecelakaan di lapangan menjadi tanggung jawab pemain.</li>
            <li>Kerusakan fasilitas akibat kelalaian ditanggung penyewa.</li>
            <li>Tidak boleh membawa alkohol.</li>
            <li>Dilarang membawa senjata tajam/api.</li>
            <li>Jika ada turnamen resmi, jadwal akan dijadwalkan ulang.</li>
            <li>Jaga barang bawaan masing-masing, kehilangan bukan tanggung jawab pengelola.</li>
            <li>Coaching hanya boleh oleh pelatih resmi.</li>
        </ul>
    </div>

    <div class="box">
        <h2>Fasilitas</h2>
        <ul>
            <li>Cafe & Resto</li>
            <li>Hot Shower</li>
            <li>Jual Makanan Ringan</li>
            <li>Jual Minuman</li>
            <li>Parkir Mobil & Motor</li>
            <li>Ruang Ganti</li>
            <li>Toilet</li>
            <li>Toko Olahraga</li>
            <li>Tribun Penonton</li>
            <li>Wi-Fi</li>
            <li>Musholla</li>
        </ul>
    </div>

    <div class="right">
        <div class="harga">
            <small>Mulai dari</small><br>
            <strong>Rp 175.000</strong> <small>/ sesi</small><br><br>
            <a href="index.php" class="btn">Cek Ketersediaan</a>
        </div>
    </div>
</div>

</body>
</html>
