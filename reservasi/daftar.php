<?php
session_start();

// tampilkan error kalau ada
error_reporting(E_ALL);
ini_set('display_errors', 1);

// koneksi SQLite pakai path absolut biar pasti ke file yang sama
$db = new SQLite3(__DIR__ . '/reservasidb.db');

// proses register
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // cek apakah username sudah ada
    $check = $db->prepare("SELECT id FROM users WHERE username = :username");
    $check->bindValue(":username", $username, SQLITE3_TEXT);
    $exists = $check->execute()->fetchArray(SQLITE3_ASSOC);

    if ($exists) {
        $error = "Username sudah digunakan!";
    } else {
        // simpan password langsung (plain text, sesuai permintaan)
        $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, 'user')");
        $stmt->bindValue(":username", $username, SQLITE3_TEXT);
        $stmt->bindValue(":password", $password, SQLITE3_TEXT);

        $result = $stmt->execute();

        if ($result) {
            // otomatis login setelah daftar
            $_SESSION["login"] = true;
            $_SESSION["username"] = $username;
            $_SESSION["user_id"] = $db->lastInsertRowID();

            header("Location: login.php");
            exit;
        } else {
            $error = "Gagal daftar: " . $db->lastErrorMsg();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar - PlayPadel</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: url('padel1.jpeg') no-repeat center center fixed;
        background-size: cover;
        margin: 0; padding: 0;
    }
    .overlay {
        background: rgba(255, 182, 193, 0.8);
        max-width: 350px;
        margin: 80px auto;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
    }
    h1 {
        font-family: "Georgia", serif;
        font-style: italic;
        color: #5a2d2d;
        margin-bottom: 10px;
    }
    h2 {
        margin-bottom: 20px;
    }
    input[type="text"], input[type="password"] {
        width: 90%;
        padding: 10px;
        margin: 10px 0;
        border: none;
        border-radius: 20px;
        background: #a84d69;
        color: white;
        text-align: center;
    }
    input::placeholder {
        color: #f5c5d1;
    }
    button {
        background: #333;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        margin-top: 10px;
    }
    .login-link {
        margin-top: 15px;
        display: block;
    }
    .login-link a {
        color: red;
        text-decoration: none;
        font-weight: bold;
    }
    .error {
        color: darkred;
        margin-bottom: 10px;
    }
</style>
</head>
<body>
<div class="overlay">
    <h1>PlayPadel!</h1>
    <h2>Daftar Akun</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="username" required>
        <input type="password" name="password" placeholder="password" required>
        <br>
        <button type="submit">Buat Akun</button>
    </form>
    <div class="login-link">
        Sudah punya akun? <a href="login.php">login</a>
    </div>
</div>
</body>
</html>
