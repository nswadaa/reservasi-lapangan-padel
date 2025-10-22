<?php
session_start();

$db = new SQLite3('reservasidb.db');

// Ambil semua lapangan
$lapangan = $db->query("SELECT * FROM lapangan");

// default tanggal hari ini
$tanggal = date("Y-m-d");

// kalau ada GET tanggal, pakai tanggal dari user
if (isset($_GET['tanggal']) && !empty($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
}

// Slot jam
$slots = [
    ["09:00", "10:00"],
    ["10:00", "11:00"],
    ["11:00", "12:00"],
    ["12:00", "13:00"],
    ["13:00", "14:00"],
    ["14:00", "15:00"],
    ["15:00", "16:00"],
    ["16:00", "17:00"],
    ["17:00", "18:00"],
    ["18:00", "19:00"],
    ["19:00", "20:00"],
    ["20:00", "21:00"],
    ["21:00", "22:00"],
];

$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? null;

// Cek apakah user punya transaksi sebelumnya
$hasTransaction = false;
if ($user_id) {
    $check = $db->prepare("SELECT COUNT(*) AS total FROM transaksi WHERE user_id = :uid");
    $check->bindValue(':uid', $user_id, SQLITE3_INTEGER);
    $result = $check->execute()->fetchArray(SQLITE3_ASSOC);
    $hasTransaction = $result['total'] > 0;
}
?>
<!DOCTYPE html>
<html>
<head>
        <!-- Keranjang -->
    <div id="cart">
        <h3>Keranjang</h3>
        <ul id="cartItems"></ul>
        <div class="total">Total: Rp <span id="cartTotal">0</span></div>
        <form method="post" action="checkout.php">
            <input type="hidden" name="cartData" id="cartData">
            <button type="submit">Checkout</button>
        </form>
    </div>

    <div id="toggleCart">🛒</div>

    <style>
    #cart {
        position: fixed;
        top: 20px;
        right: 20px;
        width: 320px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        padding: 15px;
        display: none;
        z-index: 999;
        max-height: 80vh;
        overflow-y: auto;
    }

    #cart h3 {
        margin-top: 0;
        text-align: center;
        font-size: 20px;
        color: #007BFF;
    }

    #cartItems {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    #cartItems li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f2f2f2;
        margin-bottom: 8px;
        padding: 8px 10px;
        border-radius: 8px;
        font-size: 14px;
    }

    #cartItems li:hover {
        background: #e0e0e0;
    }

    .delete-btn {
        background: #f44336;
        border: none;
        color: white;
        font-weight: bold;
        padding: 5px 8px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
    }

    .delete-btn:hover {
        background: #d32f2f;
    }

    .session-input {
        width: 40px;
        text-align: center;
        font-size: 14px;
        margin: 0 5px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    #cart .total {
        text-align: right;
        font-weight: bold;
        margin-top: 10px;
        font-size: 16px;
    }

    #cart form button {
        width: 100%;
        padding: 12px;
        background: #007BFF;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        margin-top: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    #cart form button:hover {
        background: #0056b3;
    }

    #toggleCart {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #007BFF;
        color: white;
        padding: 14px 18px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        z-index: 1000;
        transition: 0.3s;
    }
    #toggleCart:hover { background:#0056b3; }
    </style>

    <script>
    let cart = [];
    let total = 0;

    function addToCart(lapangan_id, lapangan, tanggal, jam_mulai, jam_selesai, harga) {
        // default jumlah sesi = 1
        cart.push({lapangan_id, lapangan, tanggal, jam_mulai, jam_selesai, harga, jumlah_sesi:1});
        updateCart();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        updateCart();
    }

    function updateCart() {
        let list = document.getElementById('cartItems');
        list.innerHTML = '';
        total = 0;
        cart.forEach((item, index) => {
            total += item.harga * item.jumlah_sesi;
            let li = document.createElement('li');
            li.innerHTML = `
                <div>
                    <strong>${item.lapangan}</strong><br>
                    ${item.tanggal} | ${item.jam_mulai}-${item.jam_selesai}<br>
                    Sesi: <input type="number" class="session-input" min="1" value="${item.jumlah_sesi}" onchange="updateSesi(${index}, this.value)">
                    <br>Rp ${(item.harga*item.jumlah_sesi).toLocaleString()}
                </div>
                <button class="delete-btn" onclick="removeFromCart(${index})">×</button>
            `;
            list.appendChild(li);
        });

        document.getElementById('cartTotal').textContent = total.toLocaleString();
        document.getElementById('cartData').value = JSON.stringify(cart);
        document.getElementById('cart').style.display = cart.length > 0 ? 'block' : 'none';
    }

    function updateSesi(index, value) {
        let sesi = parseInt(value);
        if (sesi < 1) sesi = 1;
        cart[index].jumlah_sesi = sesi;
        updateCart();
    }

    document.getElementById('toggleCart').onclick = function() {
        let cartDiv = document.getElementById('cart');
        cartDiv.style.display = (cartDiv.style.display === 'none' || cartDiv.style.display === '') ? 'block' : 'none';
    };
    </script>

    <title>Booking Lapangan</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; padding:20px; margin:0; }
        header {
            background:#007BFF;
            color:white;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-radius:8px;
            margin-bottom:20px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        header a {
            color:white;
            text-decoration:none;
            background:#0056b3;
            padding:8px 12px;
            border-radius:6px;
            transition:0.3s;
        }
        header a:hover { background:#003f88; }

        .container {
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
            gap:20px;
        }

        .card {
            background:white;
            border-radius:12px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            overflow:hidden;
            transition:0.2s;
        }
        .card:hover { transform: scale(1.02); }
        .card img { width:100%; height:180px; object-fit:cover; }
        .card-body { padding:15px; }
        .title { font-size:18px; font-weight:bold; margin-bottom:5px; }
        .meta { font-size:14px; color:#555; margin-bottom:10px; }

        .jadwal {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
            gap: 8px;
        }

        .slot {
            padding:10px 6px;
            border-radius:6px;
            font-size:14px;
            text-align:center;
            white-space: nowrap;
        }
        .Booked {
            background:#ccc;
            color:#555;
            cursor: not-allowed;
        }
        .Available {
            background:#007BFF;
            color:white;
            cursor:pointer;
            border:none;
            transition:0.3s;
        }
        .Available:hover { background:#0056b3; }

        #toggleCart {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007BFF;
            color: white;
            padding: 12px 16px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        #toggleCart:hover { background:#0056b3; }

        .btn-bukti {
            display:inline-block;
            background:#28a745;
            color:white;
            padding:8px 14px;
            border-radius:6px;
            text-decoration:none;
            font-size:14px;
        }
        .btn-bukti:hover { background:#1e7e34; }
    </style>
</head>
<body>

<header>
    <div><strong>Booking Lapangan</strong></div>
    <div>
        <?php if ($username): ?>
            Login sebagai: <strong><?= htmlspecialchars($username) ?></strong>
            <?php if ($hasTransaction): ?>
                | <a class="btn-bukti" href="riwayat_transaksi.php">Lihat Riwayat Pemesanan</a>
            <?php endif; ?>
            | <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</header>

<form method="get" action="" style="margin-bottom:20px;">
    <label for="tanggal">Pilih Tanggal: </label>
    <input type="date" id="tanggal" name="tanggal"
           value="<?= htmlspecialchars($tanggal) ?>" required>
    <button type="submit">Tampilkan</button>
</form>

<p><strong>Tanggal:</strong> <?= htmlspecialchars($tanggal) ?></p>

<div class="container">
<?php while ($l = $lapangan->fetchArray(SQLITE3_ASSOC)): ?>
    <div class="card">
        <img src="<?= htmlspecialchars($l['foto'] ?: 'images/default.jpg') ?>" alt="<?= htmlspecialchars($l['nama']) ?>">
        <div class="card-body">
            <div class="title"><?= htmlspecialchars($l['nama']) ?></div>
            <div class="meta">
                Tipe: <?= htmlspecialchars($l['tipe']) ?><br>
                Lokasi: <?= htmlspecialchars($l['lokasi']) ?><br>
                Kategori: <?= htmlspecialchars($l['kategori']) ?>
            </div>

            <div class="jadwal">
                <?php foreach ($slots as $slot):
                    $jam_mulai = $slot[0];
                    $jam_selesai = $slot[1];

                    $stmt = $db->prepare("SELECT COUNT(*) as count
                        FROM transaksi
                        WHERE lapangan_id = :lapangan_id
                        AND tanggal = :tanggal
                        AND jam_mulai = :jam_mulai
                        AND jam_selesai = :jam_selesai
                        AND status IN ('paid')");
                    $stmt->bindValue(':lapangan_id', $l['id'], SQLITE3_INTEGER);
                    $stmt->bindValue(':tanggal', $tanggal, SQLITE3_TEXT);
                    $stmt->bindValue(':jam_mulai', $jam_mulai, SQLITE3_TEXT);
                    $stmt->bindValue(':jam_selesai', $jam_selesai, SQLITE3_TEXT);
                    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
                    $status = $result ? $result['count'] : 0;
                ?>

                <?php if ($status > 0): ?>
                    <span class="slot Booked"><?= htmlspecialchars($jam_mulai) ?>-<?= htmlspecialchars($jam_selesai) ?></span>
                <?php else: ?>
                    <?php if ($user_id): ?>
                        <button type="button" class="slot Available"
                            onclick="addToCart('<?= htmlspecialchars($l['id']) ?>','<?= htmlspecialchars($l['nama']) ?>', '<?= htmlspecialchars($tanggal) ?>', '<?= htmlspecialchars($jam_mulai) ?>', '<?= htmlspecialchars($jam_selesai) ?>', 175000)">
                            <?= htmlspecialchars($jam_mulai) ?>-<?= htmlspecialchars($jam_selesai) ?>
                        </button>
                    <?php else: ?>
                        <button type="button" class="slot Available"
                            onclick="alert('⚠️ Silakan login dulu!'); window.location.href='login.php';">
                            <?= htmlspecialchars($jam_mulai) ?>-<?= htmlspecialchars($jam_selesai) ?>
                        </button>
                    <?php endif; ?>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<!-- keranjang -->
<div id="cart">
    <h3>Keranjang</h3>
    <ul id="cartItems"></ul>
    <div class="total">Total: Rp <span id="cartTotal">0</span></div>
    <form method="post" action="checkout.php">
        <input type="hidden" name="cartData" id="cartData">
        <button type="submit">Checkout</button>
    </form>
</div>

<div id="toggleCart">🛒</div>

<script>
let cart = [];
let total = 0;

function addToCart(lapangan_id, lapangan, tanggal, jam_mulai, jam_selesai, harga) {
    cart.push({lapangan_id, lapangan, tanggal, jam_mulai, jam_selesai, harga});
    total += harga;
    updateCart();
}

function removeFromCart(index) {
    const list = document.getElementById('cartItems');
    const item = list.children[index];
    if (!item) return;
    item.classList.add('fade-out');
    setTimeout(() => {
        total -= cart[index].harga;
        cart.splice(index, 1);
        updateCart();
    }, 300);
}

function updateCart() {
    let list = document.getElementById('cartItems');
    list.innerHTML = '';
    cart.forEach((item, index) => {
        let li = document.createElement('li');
        li.innerHTML = `${item.lapangan} | ${item.tanggal} | ${item.jam_mulai}-${item.jam_selesai} | Rp ${item.harga.toLocaleString()}
            <button class="delete-btn" onclick="removeFromCart(${index})">🗑️</button>`;
        list.appendChild(li);
    });
    document.getElementById('cartTotal').textContent = total.toLocaleString();
    document.getElementById('cartData').value = JSON.stringify(cart);
    document.getElementById('cart').style.display = cart.length > 0 ? 'block' : 'none';
}

document.getElementById('toggleCart').onclick = function() {
    let cartDiv = document.getElementById('cart');
    cartDiv.style.display = (cartDiv.style.display === 'none' || cartDiv.style.display === '') ? 'block' : 'none';
};
</script>
</body>
</html>
