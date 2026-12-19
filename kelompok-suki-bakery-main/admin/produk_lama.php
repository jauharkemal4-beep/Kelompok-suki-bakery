<?php
include '../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Produk | K1 Bakery</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #171717;
    color: white;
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
    border-radius: 8px;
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
    margin-bottom: 30px;
}

.header h1 {
    color: #ffcc33;
    margin-bottom: 10px;
}

.header p {
    color: #aaa;
}

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.search {
    padding: 12px;
    width: 280px;
    border: 1px solid #444;
    border-radius: 7px;
    background: #252525;
    color: white;
}

.btn {
    background: #ffcc33;
    color: #171717;
    padding: 12px 18px;
    border: none;
    border-radius: 7px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.table-box {
    background: #222;
    padding: 20px;
    border-radius: 12px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 17px 12px;
    text-align: left;
    border-bottom: 1px solid #444;
    white-space: nowrap;
}

th {
    color: #ffcc33;
}

td {
    color: #ddd;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #aaa;
}

@media(max-width: 800px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .toolbar {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">K1 Bakery.</div>

    <p>MENU UTAMA</p>

    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php" class="active">Produk</a>
    <a href="pesanan.php">Pesanan</a>
    <a href="pelanggan.php">Pelanggan</a>

    <p>LAINNYA</p>
    <a href="login.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h1>Manajemen Produk</h1>
        <p>Kelola seluruh produk K1 Bakery di sini.</p>
    </div>

    <div class="toolbar">

        <input
            type="text"
            class="search"
            placeholder="Cari nama produk..."
        >

        <a href="tambah_produk.php" class="btn">
            + Tambah Produk
        </a>

    </div>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
<tbody>
<?php
$no = 1;

if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama_produk']); ?></td>
        <td><?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
        <td><?= $row['stok']; ?></td>
        <td>
            <a href="edit_produk.php?id=<?= $row['id_produk']; ?>">Edit</a>
            |
            <a href="hapus_produk.php?id=<?= $row['id_produk']; ?>"
               onclick="return confirm('Yakin ingin menghapus produk ini?')">
               Hapus
            </a>
        </td>
    </tr>
<?php
    }
} else {
?>
   <tbody>
<?php
$no = 1;

while ($produk = mysqli_fetch_assoc($query)) {
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($produk['nama_produk']); ?></td>
        <td><?= htmlspecialchars($produk['id_kategori']); ?></td>
        <td>Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></td>
        <td><?= $produk['stok']; ?></td>
        <td>
            <a href="edit_produk.php?id=<?= $produk['id_produk']; ?>">Edit</a>
            |
            <a href="hapus_produk.php?id=<?= $produk['id_produk']; ?>">Hapus</a>
        </td>
    </tr>
<?php } ?>
</tbody>

    </div>

</div>

</body>
</html>