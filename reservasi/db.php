<?php
// Lokasi file database
$db_file = __DIR__ . "/reservasidb.db";

try {
    $db = new SQLite3($db_file);
    $db->busyTimeout(5000);
    $db->exec("PRAGMA journal_mode = WAL;");
} catch (Exception $e) {
    die("Gagal koneksi DB: " . $e->getMessage());
}