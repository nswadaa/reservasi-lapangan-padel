<?php
$db = new SQLite3(__DIR__ . '/reservasidb.db');

// --- update tabel users ---
try {
    $db->exec("ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'member'");
    echo "Kolom 'role' berhasil ditambahkan ke tabel users.<br>";
} catch (Exception $e) {
    echo "Kolom 'role' sudah ada di tabel users.<br>";
}

// --- update tabel lapangan ---
$kolomLapangan = [
    "nama_lapangan TEXT",
    "tipe TEXT",
    "lokasi TEXT",
    "kategori TEXT",
    "foto TEXT"
];

foreach ($kolomLapangan as $kolom) {
    try {
        $db->exec("ALTER TABLE lapangan ADD COLUMN $kolom");
        echo "Kolom $kolom berhasil ditambahkan ke tabel lapangan.<br>";
    } catch (Exception $e) {
        echo "Kolom $kolom sudah ada di tabel lapangan.<br>";
    }
}

echo "<br>✅ Update tabel selesai tanpa menghapus data lama!";
?>
