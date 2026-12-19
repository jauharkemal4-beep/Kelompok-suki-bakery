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
    <link rel="stylesheet" type="text/css" href="../style/admin.css">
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