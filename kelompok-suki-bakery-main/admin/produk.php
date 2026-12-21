<?php
require_once 'cek_login.php';
require '../config/koneksi.php';
require '_produk_fungsi.php';
require '_tema.php';

$kategori = ambil_kategori($koneksi);
$pesan = $_GET['pesan'] ?? '';
$gagal = '';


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
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk | K1 Bakery</title>
    <?php tema_css(); ?>
</head>
<body>
<?php tema_sidebar('produk'); ?>

<div class="main">
    <h1>Data Produk</h1>
    <?php if ($pesan): ?><div class="alert ok">Data berhasil <?= h($pesan) ?>.</div><?php endif; ?>
    <?php if ($gagal): ?><div class="alert err"><?= h($gagal) ?></div><?php endif; ?>

    <div class="section">
        <div class="toolbar">
            <a class="chip <?= $filter === 0 ? 'active' : '' ?>" href="produk.php">Semua</a>
            <?php foreach ($kategori as $id => $nama): ?>
                <a class="chip <?= $filter === (int)$id ? 'active' : '' ?>" href="?kategori=<?= (int)$id ?>"><?= h($nama) ?></a>
            <?php endforeach; ?>
            <span class="spacer"></span>
            <a class="btn" href="tambah_produk.php">+ Tambah Produk</a>
        </div>

        <table>
            <thead>
                <tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php $ada = false; while ($r = $hasil->fetch_assoc()): $ada = true; ?>
                <tr>
                    <td><?php if ($r['gambar']): ?><img src="<?= h($folder_gambar . basename($r['gambar'])) ?>" alt=""><?php endif; ?></td>
                    <td><?= h($r['nama_produk']) ?></td>
                    <td><?= h($kategori[(int)$r['id_kategori']] ?? '-') ?></td>
                    <td>Rp <?= number_format((float)$r['harga'], 0, ',', '.') ?></td>
                    <td class="<?= (int)$r['stok'] === 0 ? 'stok-habis' : '' ?>"><?= (int)$r['stok'] ?></td>
                    <td>
                        <span class="badge <?= $r['tersedia'] ? 'hijau' : 'abu' ?>"><?= $r['tersedia'] ? 'Tersedia' : 'Nonaktif' ?></span>
                        <?php if ($r['unggulan']): ?><span class="badge kuning">Unggulan</span><?php endif; ?>
                    </td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil abu" href="edit_produk.php?id=<?= (int)$r['id_produk'] ?>">Edit</a>
                            <form method="post" onsubmit="return confirm('Hapus produk ini?')">
                                <input type="hidden" name="hapus_id" value="<?= (int)$r['id_produk'] ?>">
                                <button type="submit" class="btn kecil bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (!$ada): ?><tr><td colspan="7">Belum ada produk</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>