<?php
$db = new SQLite3(_DIR_ . '/reservasidb.db');

// hash password baru
$password = password_hash("admin123", PASSWORD_DEFAULT);

// update admin
$db->exec("UPDATE admins SET password = '$password' WHERE username = 'admin'");

echo "Password admin berhasil direset ke 'admin123'";