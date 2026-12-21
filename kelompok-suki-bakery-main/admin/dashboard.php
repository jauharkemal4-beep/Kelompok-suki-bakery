<?php
require_once 'cek_login.php';
require_once "../config/koneksi.php";
$totalProduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'];
$totalPesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan"))['total'];
$totalPelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT no_hp) AS total FROM pesanan"))['total'];
$pesananTerbaru = mysqli_query($conn, "SELECT kode_pesanan, nama_pembeli, dibuat_pada, status FROM pesanan ORDER BY id_pesanan DESC LIMIT 5");
?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | K1 Bakery</title>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #171717;
        color: beige;
    }

    
    .sidebar {
        width: 245px;
        height: 100vh;
        position: fixed;
        background: #101010;
        padding: 30px 20px;
        border-right: 1px solid #333;
    }

    .logo {
        color: #ffcc33;
        font-size: 27px;
        font-weight: bold;
        margin-bottom: 45px;
    }

    .sidebar p {
        color: #999;
        font-size: 12px;
        margin: 20px 12px 12px;
    }

    .sidebar a {
        display: block;
        padding: 14px;
        margin-bottom: 9px;
        color: #ddd;
        text-decoration: none;
        transition: .3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #ffcc33;
        color: #171717;
        font-weight: bold;
    }

    
    .main {
        margin-left: 245px;
        padding: 35px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
    }

    .header h1 {
        color: #ffcc33;
        font-size: 29px;
    }

    .header p {
        color: #aaa;
        margin-top: 8px;
    }

    .admin {
        background: #292929;
        padding: 12px 20px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .card {
        background: #fff;
        color: #222;
        padding: 25px;
        
    }

    .card p {
        color: #777;
        margin-bottom: 15px;
    }

    .card h2 {
        font-size: 30px;
    }

    
    .section {
        margin-top: 35px;
        background: #222;
        padding: 25px;
    }

    .section h2 {
        color: #ffcc33;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #444;
    }

    th {
        color: #ffcc33;
    }

    td {
        color: #ddd;
    }

    @media(max-width: 850px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }

        .main {
            margin-left: 0;
            padding: 20px;
        }

        .cards {
            grid-template-columns: 1fr;
        }

        .header {
            flex-wrap: wrap;
            gap: 15px;
        }
    }
    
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

        <a href="dashboard.php" class="active">
            Dashboard
        </a>

        <a href="produk.php">
            Produk
        </a>

        <a href="pesanan.php">
            Pesanan
        </a>

        <a href="pelanggan.php">
            Pelanggan
        </a>

        <p>LAINNYA</p>

        <a href="logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>

    </div>

    
    <div class="main">

        <div class="header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di panel admin K1 Bakery.</p>
            </div>
        </div>

    <div class="cards">

    <div class="card">
        <p>Total Produk</p>
        <h2><?= $totalProduk ?></h2>
    </div>

    <div class="card">
        <p>Total Pesanan</p>
        <h2><?= $totalPesanan ?></h2>
    </div>

    <div class="card">
        <p>Total Pelanggan</p>
        <h2><?= $totalPelanggan ?></h2>
    </div>

</div>

        
        <div class="section">

            <h2>Pesanan Terbaru</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

            <tbody>
<?php if (mysqli_num_rows($pesananTerbaru) == 0) { ?>
    <tr>
        <td colspan="4">Belum ada data</td>
    </tr>
<?php } ?>

<?php while ($row = mysqli_fetch_assoc($pesananTerbaru)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['kode_pesanan']) ?></td>
        <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
        <td><?= date('d/m/Y H:i', strtotime($row['dibuat_pada'])) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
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