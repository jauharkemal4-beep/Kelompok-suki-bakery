<?php
require_once 'cek_login.php';
require_once "../config/koneksi.php";

$data = mysqli_query($conn, "
    SELECT
        MAX(nama_pembeli) AS nama_pembeli,
        no_hp,
        MAX(email) AS email,
        COUNT(*) AS jumlah_pesanan,
        SUM(total_harga) AS total_belanja,
        MAX(dibuat_pada) AS terakhir
    FROM pesanan
    GROUP BY no_hp
    ORDER BY terakhir DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pelanggan | K1 Bakery</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: #171717; color: #fff; }
.sidebar { width: 245px; height: 100vh; position: fixed; background: #101010; padding: 30px 20px; border-right: 1px solid #333; }
.logo { color: #ffcc33; font-size: 27px; font-weight: bold; margin-bottom: 45px; }
.sidebar p { color: #999; font-size: 12px; margin: 20px 12px 12px; }
.sidebar a { display: block; padding: 14px; margin-bottom: 9px; color: #ddd; text-decoration: none; }
.sidebar a:hover, .sidebar a.active { background: #ffcc33; color: #171717; font-weight: bold; }
.main { margin-left: 245px; padding: 35px; }
h1 { color: #ffcc33; margin-bottom: 25px; }
.section { background: #222; padding: 25px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #444; }
th { color: #ffcc33; }
td { color: #ddd; }

.menu-toggle { display: none; position: fixed; top: 12px; left: 12px; z-index: 30; width: 42px; height: 42px; border: 0; border-radius: 8px; background: #ffcc33; color: #171717; font-size: 22px; cursor: pointer; }
@media (max-width: 800px) {
    .menu-toggle { display: block; }
    .sidebar { position: fixed; top: 0; left: 0; width: 245px; height: 100vh; padding-top: 70px; z-index: 20; transform: translateX(-100%); transition: transform .25s; overflow-y: auto; }
    .sidebar.buka { transform: none; }
    .main { margin-left: 0; padding: 70px 16px 20px; }
}
</style>
</head>
<body>

<button class="menu-toggle" id="menuToggle" aria-label="Menu">&#9776;</button>
<div class="sidebar">
    <div class="logo">K1 Bakery.</div>
    <p>MENU UTAMA</p>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Produk</a>
    <a href="pesanan.php">Pesanan</a>
    <a href="pelanggan.php" class="active">Pelanggan</a>
    <p>LAINNYA</p>
    <a href="login.php">Logout</a>
</div>

<div class="main">
    <h1>Data Pelanggan</h1>

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Jumlah Pesanan</th>
                    <th>Total Belanja</th>
                    <th>Pesanan Terakhir</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0) { ?>
                <tr><td colspan="6">Belum ada pelanggan</td></tr>
            <?php } ?>

            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                    <td><?= $row['email'] ? htmlspecialchars($row['email']) : '-' ?></td>
                    <td><?= $row['jumlah_pesanan'] ?></td>
                    <td>Rp <?= number_format($row['total_belanja'], 0, ',', '.') ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['terakhir'])) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
(function () {
    var sidebar = document.querySelector('.sidebar');
    var tombol = document.getElementById('menuToggle');
    tombol.addEventListener('click', function () { sidebar.classList.toggle('buka'); });
    document.addEventListener('click', function (e) {
        if (!sidebar.contains(e.target) && !tombol.contains(e.target)) sidebar.classList.remove('buka');
    });
})();
</script>
</body>
</html>