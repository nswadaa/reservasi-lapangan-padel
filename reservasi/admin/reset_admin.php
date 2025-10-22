<?php
// koneksi ke database (file reservasidb.db ada di folder "reservasi")
$db = new SQLite3(__DIR__ . '/../reservasidb.db');

// bikin hash baru dari password "admin123"
$newPass = password_hash("admin123", PASSWORD_DEFAULT);

// update password admin
$db->exec("UPDATE admins SET password = '$newPass' WHERE username = 'admin'");

echo "Password admin berhasil direset ke 'admin123'.";