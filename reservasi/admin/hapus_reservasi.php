<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'] ?? 0;
$db->exec("DELETE FROM reservasi WHERE id = $id");

header("Location: dashboard.php");
exit;
?>
