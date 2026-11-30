<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Ormawa</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body class="page-registrasi">
    <div class="login-container">
        <h2>Registrasi ORMAWA</h2>
        <form id="registrasiForm" method="POST" action="koneksi/simpan_registrasi.php" onsubmit="return validateRegistrasi()">
            <input type="text" name="nim" id="nim" placeholder="NIM" maxlength="8" required>
            <input type="text" name="nama" id="nama" placeholder="Nama Lengkap" maxlength="100" required>

            <div class="radio-label">Jenis Kelamin</div>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="Laki-Laki" required> Laki-Laki</label>
                <label><input type="radio" name="gender" value="Perempuan"> Perempuan</label>
            </div>

            <input type="text" name="notelp" id="notelp" placeholder="No. Telepon" maxlength="13" required>
            <input type="email" name="email" id="email" placeholder="Email" maxlength="100" required>
            <input type="text" name="kelas" id="kelas" placeholder="Kelas" maxlength="10" required>
            <input type="text" name="prodi" id="prodi" placeholder="Program Studi" maxlength="50" required>
            <textarea name="alamat" id="alamat" placeholder="Alamat" rows="3" required></textarea>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="password" name="konfirmasi" id="konfirmasi" placeholder="Konfirmasi Password" required>

            <button type="submit">Daftar</button>
        </form>
        <p id="errorMessage" class="error-message"></p>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>

    <script src="javascript/script.js"></script>
</body>
</html>
