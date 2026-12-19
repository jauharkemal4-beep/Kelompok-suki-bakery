<?php
// ====== PENGATURAN (sesuaikan kalau perlu) ======
// Folder foto produk milik web teman, dilihat dari folder admin.
$folder_gambar = '/kelompok-suki-bakery-main/images/';

function h($t){ return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }

// Hasil: [id_kategori => nama kategori], dibaca dari tabel kategori.
function ambil_kategori($koneksi){
    $out = [];
    $hasil = $koneksi->query("SELECT * FROM kategori");
    while ($b = $hasil->fetch_assoc()) {
        $kunci = array_keys($b);
        $id = $b['id_kategori'] ?? $b[$kunci[0]];
        $kolom = null;
        foreach (['nama_kategori','nama','kategori'] as $k) { if (isset($b[$k])) { $kolom = $k; break; } }
        if (!$kolom) $kolom = $kunci[1] ?? $kunci[0];
        $out[(int)$id] = $b[$kolom];
    }
    return $out;
}

function buat_slug($koneksi, $nama){
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $nama), '-'));
    if ($slug === '') $slug = 'produk';
    $dasar = $slug; $i = 2;
    $s = $koneksi->prepare("SELECT 1 FROM produk WHERE slug=?");
    while (true) {
        $s->bind_param('s', $slug);
        $s->execute();
        if (!$s->get_result()->fetch_row()) return $slug;
        $slug = $dasar . '-' . $i++;
    }
}

// Return [namaFile, pesanError]. Tanpa file => [null, null]
function upload_gambar($file, $folder){
    if ($file['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($file['error'] !== UPLOAD_ERR_OK) return [null, 'Upload foto gagal.'];
    if ($file['size'] > 2*1024*1024) return [null, 'Ukuran foto maksimal 2 MB.'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp'])) return [null, 'Format foto harus JPG, PNG, atau WEBP.'];
    if (!@getimagesize($file['tmp_name'])) return [null, 'File bukan gambar.'];
    $nama = 'produk_' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../images/' . $nama)) return [null, 'Gagal menyimpan foto.'];
    return [$nama, null];
}

function form_produk($d, $error, $tombol, $kategori){
    global $folder_gambar;
    ?>
    <?php if ($error): ?><p style="color:#c00"><?= h($error) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <p><label>Nama produk<br>
            <input type="text" name="nama_produk" value="<?= h($d['nama_produk']) ?>" required maxlength="120"></label></p>
        <p><label>Kategori<br>
            <select name="id_kategori" required>
                <?php foreach ($kategori as $id => $nama): ?>
                    <option value="<?= (int)$id ?>" <?= (int)$d['id_kategori']===(int)$id ? 'selected' : '' ?>><?= h($nama) ?></option>
                <?php endforeach; ?>
            </select></label></p>
        <p><label>Harga (Rp)<br>
            <input type="number" name="harga" value="<?= h((float)$d['harga']) ?>" min="0" step="any" required></label></p>
        <p><label>Stok<br>
            <input type="number" name="stok" value="<?= (int)$d['stok'] ?>" min="0" required></label></p>
        <p><label>Deskripsi<br>
            <textarea name="deskripsi" rows="4" cols="40"><?= h($d['deskripsi']) ?></textarea></label></p>
        <p><label><input type="checkbox" name="tersedia" value="1" <?= $d['tersedia'] ? 'checked' : '' ?>> Tersedia</label><br>
           <label><input type="checkbox" name="unggulan" value="1" <?= $d['unggulan'] ? 'checked' : '' ?>> Produk unggulan</label></p>
        <p><label>Foto (JPG/PNG/WEBP, maks 2 MB)<br>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></label>
            <?php if ($d['gambar']): ?><br><img src="<?= h($folder_gambar . basename($d['gambar'])) ?>" alt="" width="100"><br><small>Kosongkan kalau foto tidak diganti.</small><?php endif; ?>
        </p>
        <button type="submit"><?= h($tombol) ?></button>
        <a href="produk.php">Batal</a>
    </form>
    <?php
}
