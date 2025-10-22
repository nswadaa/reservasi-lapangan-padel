<?php
session_start();

// koneksi SQLite
$db = new SQLite3('reservasidb.db');

// proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindValue(":username", $username, SQLITE3_TEXT);
    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    // cek login tanpa hash (plain text)
    if ($result && $password === $result["password"]) {
        $_SESSION["login"] = true;
        $_SESSION["user_id"] = $result["id"];
        $_SESSION["username"] = $result["username"];

        // cek apakah ada halaman tujuan
        if (!empty($_SESSION["redirect_after_login"])) {
            $redirect = $_SESSION["redirect_after_login"];
            unset($_SESSION["redirect_after_login"]);
            header("Location: $redirect");
        } else {
            header("Location: lapangan.php"); // default
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - PlayPadel</title>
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
    .register-link {
        margin-top: 15px;
        display: block;
    }
    .register-link a {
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
    <h2>Log in</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="username" required>
        <input type="password" name="password" placeholder="password" required>
        <br>
        <button type="submit">Masuk</button>
    </form>
    <div class="register-link">
        Belum punya akun? <a href="daftar.php">daftar</a>
    </div>
</div>
</body>
</html>
