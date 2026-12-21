<?php
require_once "../config/koneksi.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$pesanError = "";

if (isset($_POST['ubah_status'])) {
    $id = (int) $_POST['id_pesanan'];
    $statusBaru = $_POST['status'] ?? '';
    $statusAktif = ['baru', 'diproses', 'siap'];

    try {
        $conn->begin_transaction();

        $q = $conn->prepare("SELECT status FROM pesanan WHERE id_pesanan = ? FOR UPDATE");
        $q->bind_param('i', $id);
        $q->execute();
        $lama = $q->get_result()->fetch_assoc();

        $kolomSt = mysqli_fetch_assoc(mysqli_query($conn, "SHOW COLUMNS FROM pesanan LIKE 'status'"));
        preg_match_all("/'([^']+)'/", $kolomSt['Type'], $cc);

        if ($lama && in_array($statusBaru, $cc[1], true) && $statusBaru !== $lama['status']) {
            $statusLama = $lama['status'];

            if ($statusBaru === 'dibatalkan' && in_array($statusLama, $statusAktif, true)) {
                $u = $conn->prepare("UPDATE produk p JOIN detail_pesanan d ON d.id_produk = p.id_produk
                                    SET p.stok = p.stok + d.jumlah WHERE d.id_pesanan = ?");
                $u->bind_param('i', $id);
                $u->execute();
            } elseif ($statusLama === 'dibatalkan') {
                $cek = $conn->prepare("SELECT COUNT(*) FROM detail_pesanan d JOIN produk p ON p.id_produk = d.id_produk
                                    WHERE d.id_pesanan = ? AND p.stok < d.jumlah");
                $cek->bind_param('i', $id);
                $cek->execute();
                if ((int)$cek->get_result()->fetch_row()[0] > 0) {
                    throw new Exception("Stok tidak cukup untuk mengaktifkan lagi pesanan ini.");
                }
                $u = $conn->prepare("UPDATE produk p JOIN detail_pesanan d ON d.id_produk = p.id_produk
                                    SET p.stok = p.stok - d.jumlah WHERE d.id_pesanan = ?");
                $u->bind_param('i', $id);
                $u->execute();
            }

            $s = $conn->prepare("UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
            $s->bind_param('si', $statusBaru, $id);
            $s->execute();
        }

        $conn->commit();
        header("Location: pesanan.php");
        exit;
    } catch (Throwable $e) {
        try { $conn->rollback(); } catch (Throwable $x) {}
        $pesanError = $e->getMessage();
    }
}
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
.sidebar a { display: block; padding: 14px; margin-bottom: 9px; color: #ddd; text-decoration: none; }
.sidebar a:hover, .sidebar a.active { background: #ffcc33; color: #171717; font-weight: bold; }
.main { margin-left: 245px; padding: 35px; }
h1 { color: #ffcc33; margin-bottom: 25px; }
.section { background: #222; padding: 25px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #444; }
th { color: #ffcc33; }
td { color: #ddd; }
select, button { padding: 6px; }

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
    <a href="pesanan.php" class="active">Pesanan</a>
    <a href="pelanggan.php">Pelanggan</a>
    <p>LAINNYA</p>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Data Pesanan</h1>
    <?php if ($pesanError) { ?>
        <p style="color:#ff6b6b;margin-bottom:15px;"><?= htmlspecialchars($pesanError) ?></p>
    <?php } ?>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0) { ?>
                <tr><td colspan="8">Belum ada pesanan</td></tr>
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
                    <td>
                        <form method="post" action="hapus_pesanan.php" onsubmit="return confirm('Hapus pesanan ini?');">
                        <input type="hidden" name="id_pesanan" value="<?= (int)$row['id_pesanan'] ?>">
                        <button type="submit">Hapus</button>
                        </form>
                    </td>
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