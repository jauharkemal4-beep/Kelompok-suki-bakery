    <?php
include '../config/koneksi.php';

$pesan = '';

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['simpan'])) {

    $id_kategori = $_POST['id_kategori'];
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Membuat slug otomatis
    $slug = strtolower($nama_produk);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    $sql = "INSERT INTO produk
            (id_kategori, nama_produk, slug, deskripsi,
             harga, stok, tersedia, unggulan)
            VALUES (?, ?, ?, ?, ?, ?, 1, 0)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssdi",
        $id_kategori,
        $nama_produk,
        $slug,
        $deskripsi,
        $harga,
        $stok
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: produk.php");
        exit;
    } else {
        $pesan = "Gagal menambahkan produk: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk | K1 Bakery</title>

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
    padding: 35px;
}

.container {
    max-width: 750px;
    margin: auto;
    background: #222;
    padding: 30px;
    border-radius: 12px;
}

h1 {
    color: #ffcc33;
    margin-bottom: 10px;
}

p {
    color: #aaa;
    margin-bottom: 25px;
}

label {
    display: block;
    margin: 18px 0 8px;
}

input, textarea, select {
    width: 100%;
    padding: 13px;
    background: #303030;
    color: white;
    border: 1px solid #555;
    border-radius: 0px;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

button, .kembali {
    display: inline-block;
    margin-top: 25px;
    padding: 13px 20px;
    background: #ffcc33;
    color: #171717;
    border: none;
    border-radius: 0px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.kembali {
    background: #444;
    color: white;
    margin-left: 8px;
}

.error {
    color: #ff7777;
    margin-top: 15px;
}
</style>
</head>

<body>

<div class="container">

    <h1>Tambah Produk</h1>
    <p>Masukkan informasi produk baru K1 Bakery.</p>

    <?php if ($pesan != '') { ?>
        <div class="error">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Kategori</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>

            <?php while ($kat = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $kat['id_kategori']; ?>">
                    <?= htmlspecialchars($kat['nama_kategori']); ?>
                </option>
            <?php } ?>

        </select>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required></textarea>

        <label>Harga</label>
        <input type="number" name="harga"
               min="0" step="0.01" required>

        <label>Stok</label>
        <input type="number" name="stok"
               min="0" required>

        <button type="submit" name="simpan">
            Simpan Produk
        </button>

        <a href="produk.php" class="kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>