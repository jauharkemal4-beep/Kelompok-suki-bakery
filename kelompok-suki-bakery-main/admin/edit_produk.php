<?php
require_once 'cek_login.php';
require '../config/koneksi.php';
require '_produk_fungsi.php';

$kategori = ambil_kategori($koneksi);
$id = (int)($_GET['id'] ?? 0);
$s = $koneksi->prepare("SELECT * FROM produk WHERE id_produk=?");
$s->bind_param('i', $id);
$s->execute();
$d = $s->get_result()->fetch_assoc();
if (!$d) { header('Location: produk.php'); exit; }
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d['nama_produk'] = trim($_POST['nama_produk'] ?? '');
    $d['id_kategori'] = (int)($_POST['id_kategori'] ?? 0);
    $d['harga'] = max(0, (float)($_POST['harga'] ?? 0));
    $d['stok'] = max(0, (int)($_POST['stok'] ?? 0));
    $d['deskripsi'] = trim($_POST['deskripsi'] ?? '');
    $d['tersedia'] = isset($_POST['tersedia']) ? 1 : 0;
    $d['unggulan'] = isset($_POST['unggulan']) ? 1 : 0;

    if ($d['nama_produk'] === '' || !isset($kategori[$d['id_kategori']])) {
        $error = 'Nama dan kategori wajib diisi.';
    } else {
        [$gambar_baru, $error] = upload_gambar($_FILES['gambar'], $folder_gambar);
    }
    if (!$error) {
        $gambar = $gambar_baru ?: $d['gambar'];
        $s = $koneksi->prepare("UPDATE produk SET id_kategori=?, nama_produk=?, deskripsi=?, harga=?, stok=?, gambar=?, tersedia=?, unggulan=? WHERE id_produk=?");
        $s->bind_param('issdisiii', $d['id_kategori'], $d['nama_produk'], $d['deskripsi'], $d['harga'], $d['stok'], $gambar, $d['tersedia'], $d['unggulan'], $id);
        $s->execute();
        header('Location: produk.php?pesan=diperbarui'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk | K1 Bakery</title>
    <?php tema_css(); ?>
</head>
<body>
<?php tema_sidebar('produk'); ?>

<div class="main">
    <h1>Edit Produk</h1>
    <div class="section">
        <?php form_produk($d, $error, 'Perbarui', $kategori); ?>
    </div>
</div>

</body>
</html>
