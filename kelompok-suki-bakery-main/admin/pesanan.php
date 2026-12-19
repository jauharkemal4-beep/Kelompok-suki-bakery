<?php
require_once "../config/koneksi.php";

// ubah status pesanan
if (isset($_POST['ubah_status'])) {
    $id = (int) $_POST['id_pesanan'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id_pesanan=$id");
    header("Location: pesanan.php");
    exit;
}

// ambil pilihan status langsung dari database
$kolom = mysqli_fetch_assoc(mysqli_query($conn, "SHOW COLUMNS FROM pesanan LIKE 'status'"));
preg_match_all("/'([^']+)'/", $kolom['Type'], $cocok);
$daftarStatus = $cocok[1];

$data = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan | K1 Bakery</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: #171717; color: #fff; }
.sidebar { width: 245px; height: 100vh; position: fixed; background: #101010; padding: 30px 20px; border-right: 1px solid #333; }
.logo { color: #ffcc33; font-size: 27px; font-weight: bold; margin-bottom: 45px; }
.sidebar p { color: #999; font-size: 12px; margin: 20px 12px 12px; }
.sidebar a { display: block; padding: 14px; margin-bottom: 9px; color: #ddd; text-decoration: none; border-radius: 8px; }
.sidebar a:hover, .sidebar a.active { background: #ffcc33; color: #171717; font-weight: bold; }
.main { margin-left: 245px; padding: 35px; }
h1 { color: #ffcc33; margin-bottom: 25px; }
.section { background: #222; padding: 25px; border-radius: 12px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #444; }
th { color: #ffcc33; }
td { color: #ddd; }
select, button { padding: 6px; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">K1 Bakery.</div>
    <p>MENU UTAMA</p>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Produk</a>
    <a href="pesanan.php" class="active">Pesanan</a>
    <a href="pelanggan.php">Pelanggan</a>
    <p>LAINNYA</p>
    <a href="login.php">Logout</a>
</div>

<div class="main">
    <h1>Data Pesanan</h1>

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pembeli</th>
                    <th>No HP</th>
                    <th>Metode Ambil</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0) { ?>
                <tr><td colspan="7">Belum ada pesanan</td></tr>
            <?php } ?>

            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['kode_pesanan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                    <td><?= htmlspecialchars($row['metode_ambil']) ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['metode_bayar']) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                            <select name="status">
                                <?php foreach ($daftarStatus as $s) { ?>
                                    <option value="<?= $s ?>" <?= $row['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php } ?>
                            </select>
                            <button type="submit" name="ubah_status">Simpan</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>