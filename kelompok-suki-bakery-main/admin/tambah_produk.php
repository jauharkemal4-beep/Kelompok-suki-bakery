<?php
require_once 'cek_login.php';
require '../config/koneksi.php';
require '_produk_fungsi.php';
require '_tema.php';

$kategori = ambil_kategori($koneksi);
$d = ['id_kategori'=>array_key_first($kategori) ?? 0,'nama_produk'=>'','deskripsi'=>'','harga'=>0,'stok'=>0,'gambar'=>'','tersedia'=>1,'unggulan'=>0];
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
        [$gambar, $error] = upload_gambar($_FILES['gambar'], $folder_gambar);
        if (!$error && !$gambar) $error = 'Foto wajib diunggah.';
    }
    if (!$error) {
        $slug = buat_slug($koneksi, $d['nama_produk']);
        $s = $koneksi->prepare("INSERT INTO produk (id_kategori,nama_produk,slug,deskripsi,harga,stok,gambar,tersedia,unggulan) VALUES (?,?,?,?,?,?,?,?,?)");
        $s->bind_param('isssdisii', $d['id_kategori'], $d['nama_produk'], $slug, $d['deskripsi'], $d['harga'], $d['stok'], $gambar, $d['tersedia'], $d['unggulan']);
        $s->execute();
        header('Location: produk.php?pesan=ditambahkan'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk | K1 Bakery</title>
    <?php tema_css(); ?>
</head>
<body>
<?php tema_sidebar('produk'); ?>

<div class="main">
    <h1>Tambah Produk</h1>
    <div class="section">
        <?php form_produk($d, $error, 'Simpan', $kategori); ?>
    </div>
</div>

</body>
</html>
