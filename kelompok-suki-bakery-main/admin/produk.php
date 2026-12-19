<?php
require '../config/koneksi.php';   // asumsi: variabel koneksi mysqli bernama $koneksi
require '_produk_fungsi.php';

$kategori = ambil_kategori($koneksi);
$pesan = $_GET['pesan'] ?? '';
$gagal = '';

// Hapus (via POST). File foto TIDAK dihapus karena dipakai web teman.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $id = (int)$_POST['hapus_id'];
    try {
        $s = $koneksi->prepare("DELETE FROM produk WHERE id_produk=?");
        $s->bind_param('i', $id);
        $s->execute();
        header('Location: produk.php?pesan=dihapus'); exit;
    } catch (mysqli_sql_exception $e) {
        $gagal = 'Produk tidak bisa dihapus karena sudah dipakai di pesanan. Edit produknya dan matikan centang "Tersedia" saja.';
    }
}

$filter = (int)($_GET['kategori'] ?? 0);
if ($filter > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_kategori=? ORDER BY nama_produk");
    $stmt->bind_param('i', $filter);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM produk ORDER BY id_kategori, nama_produk");
}
$stmt->execute();
$hasil = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - Admin</title>
    <style>
        body{font-family:sans-serif;margin:16px}
        table{border-collapse:collapse;width:100%}
        th,td{border:1px solid #ccc;padding:6px;text-align:left}
        img{width:60px;height:60px;object-fit:cover}
        .tabel{overflow-x:auto}
    </style>
</head>
<body>
    <h1>Data Produk</h1>
    <?php if ($pesan): ?><p style="color:green">Data berhasil <?= h($pesan) ?>.</p><?php endif; ?>
    <?php if ($gagal): ?><p style="color:#c00"><?= h($gagal) ?></p><?php endif; ?>
    <p>
        <a href="tambah_produk.php">+ Tambah produk</a> |
        <a href="produk.php">Semua</a>
        <?php foreach ($kategori as $id => $nama): ?> | <a href="?kategori=<?= (int)$id ?>"><?= h($nama) ?></a><?php endforeach; ?>
    </p>
    <div class="tabel">
    <table>
        <tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
        <?php while ($r = $hasil->fetch_assoc()): ?>
        <tr>
            <td><?php if ($r['gambar']): ?><img src="<?= h($folder_gambar . basename($r['gambar'])) ?>" alt=""><?php endif; ?></td>
            <td><?= h($r['nama_produk']) ?></td>
            <td><?= h($kategori[(int)$r['id_kategori']] ?? '-') ?></td>
            <td>Rp <?= number_format((float)$r['harga'], 0, ',', '.') ?></td>
            <td><?= (int)$r['stok'] ?></td>
            <td><?= $r['tersedia'] ? 'Tersedia' : 'Nonaktif' ?><?= $r['unggulan'] ? ' · Unggulan' : '' ?></td>
            <td>
                <a href="edit_produk.php?id=<?= (int)$r['id_produk'] ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
                    <input type="hidden" name="hapus_id" value="<?= (int)$r['id_produk'] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    </div>
</body>
</html>
