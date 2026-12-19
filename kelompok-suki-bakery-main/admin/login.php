<?php
session_start();
require_once '../config/koneksi.php';

if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);

        if ($admin && (password_verify($password, $admin['password']) || $password === $admin['password'])) {
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<html>
<head>
    <title>Admin</title>
<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #363737;
    margin: 0;
    padding: 30px 15px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.box {
    background-color: gold;
    width: 300px;
    margin: 0 auto;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.judul {
    display: block;
    color: #363737;
    font-size: 18px;
    font-weight: bold;
    text-align: center;
}

p {
    margin: 14px 0 4px 0;
    font-size: 14px;
}

input[type="text"], input[type="password"], select, textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 8px;
    border: 1px solid #363737;
    background-color: beige;
    font-size: 13px;
}

input[type="submit"], input[type="reset"] {
    background-color: #363737;
    color: beige;
    border: none;
    padding: 8px 16px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    display: block;
    margin: 18px auto 0;
}

input[type="submit"]:hover, input[type="reset"]:hover {
    background-color: beige;
    color: #363737;
}

.tombol {
    text-align: center;
}

.tombol input[type="submit"], .tombol input[type="reset"] {
    display: inline-block;
    margin: 18px 4px 0;
}
</style>
</head>
<body>
    <div class="box">
        <form action="login.php" method="post">
            <span class="judul">Login Admin</span>
            <?php if ($error !== ""): ?>
                <p style="color: red; font-size: 13px;"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <p>Username : <input type="text" name="username" size="25" maxlength="50"></p>
            <p>Password : <input type="password" name="password" size="25" maxlength="50"></p>
            <input type="submit" value="Kirim">
        </form>
    </div>
</body>
</html>