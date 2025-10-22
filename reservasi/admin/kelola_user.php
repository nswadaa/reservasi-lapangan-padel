<?php
session_start();
require_once __DIR__ . "/../db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$result = $db->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f0; /* pink soft */
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #d63384;
            text-align: center;
        }
        a {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 15px;
            background: #ff99cc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }
        a:hover {
            background: #e75480;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background: #ffb6c1;
            color: white;
        }
        tr:nth-child(even) {
            background: #ffe6f0;
        }
        tr:hover {
            background: #ffccd5;
        }
    </style>
</head>
<body>
    <h2>💖 Kelola Users 💖</h2>
    <a href="dashboard.php">⬅ Kembali</a>
    <table>
        <tr><th>ID</th><th>Username</th></tr>
        <?php while($row=$result->fetchArray(SQLITE3_ASSOC)){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
