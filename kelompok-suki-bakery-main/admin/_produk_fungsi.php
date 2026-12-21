<?php
$folder_gambar = '../lolol/images/';

function h($t){ return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }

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


function upload_gambar($file, $folder){
    if ($file['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($file['error'] !== UPLOAD_ERR_OK) return [null, 'Upload foto gagal.'];
    if ($file['size'] > 2*1024*1024) return [null, 'Ukuran foto maksimal 2 MB.'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp'])) return [null, 'Format foto harus JPG, PNG, atau WEBP.'];
    if (!@getimagesize($file['tmp_name'])) return [null, 'File bukan gambar.'];
    $nama = 'produk_' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../lolol/images/' . $nama)) return [null, 'Gagal menyimpan foto.'];
    return [$nama, null];
}

function form_produk($d, $error, $tombol, $kategori){
    global $folder_gambar;
    ?>
    <?php if ($error): ?><div class="alert err"><?= h($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-produk">
        <div class="field"><label>Nama produk</label>
            <input type="text" name="nama_produk" value="<?= h($d['nama_produk']) ?>" required maxlength="120"></div>
        <div class="field"><label>Kategori</label>
            <select name="id_kategori" required>
                <?php foreach ($kategori as $id => $nama): ?>
                    <option value="<?= (int)$id ?>" <?= (int)$d['id_kategori']===(int)$id ? 'selected' : '' ?>><?= h($nama) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="field"><label>Harga (Rp)</label>
            <input type="number" name="harga" value="<?= h((float)$d['harga']) ?>" min="0" step="any" required></div>
        <div class="field"><label>Stok</label>
            <input type="number" name="stok" value="<?= (int)$d['stok'] ?>" min="0" required></div>
        <div class="field"><label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"><?= h($d['deskripsi']) ?></textarea></div>
        <div class="field">
            <label class="cek"><input type="checkbox" name="tersedia" value="1" <?= $d['tersedia'] ? 'checked' : '' ?>> Tersedia</label>
            <label class="cek"><input type="checkbox" name="unggulan" value="1" <?= $d['unggulan'] ? 'checked' : '' ?>> Produk unggulan</label>
        </div>
        <div class="field"><label>Foto (JPG/PNG/WEBP, maks 2 MB)</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
            <?php if ($d['gambar']): ?>
                <div class="foto-sekarang"><img src="<?= h($folder_gambar . basename($d['gambar'])) ?>" alt=""><small>Kosongkan kalau foto tidak diganti.</small></div>
            <?php endif; ?>
        </div>
        <div class="form-aksi">
            <button type="submit" class="btn"><?= h($tombol) ?></button>
            <a href="produk.php" class="btn abu">Batal</a>
        </div>
    </form>
    <?php
}