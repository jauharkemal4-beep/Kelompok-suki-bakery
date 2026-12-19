<?php require_once __DIR__ . '/ambil_produk.php'; ?>
<?php /** @var array $produkPerKategori */ ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Halaman Produk</title>
        <link rel="stylesheet" href="style/produk.css">
    </head>
    <body>
        <header>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <a href="index.html" class="logo-link">
                <img src="images/logoK1.png" alt="Logo K1">
            </a>
            <nav id="menu">
                <a href="index.html">Home</a>
                <a href="produk.php">Product</a>
                <a href="about.html">About Us</a>
                <a href="belanja.php">SHOP NOW</a> 
            </nav>
            <div class="sosmed-header">
                <a href="https://www.facebook.com/share/19vpgTtSg8/" target="_blank">
                    <img src="images/facebook.png" alt="Facebook">
                </a>
                <a href="https://www.instagram.com/k1_cakeandbakeryshop?jplx=eDhzb2oxbHJ1NDU3" target="_blank">
                    <img src="images/instagram.png" alt="Instagram">
                </a>
            </div>
        </header>
        <div class="judul">
            <hr>
            <h5>Produk kami</h5>
        </div>
        <div class="kategori">
            <button data-filter="roti">Roti</button>
            <button data-filter="kue">Kue</button>
            <button data-filter="pastry">Pastry</button>
            <button data-filter="jajanan">Jajanan Tradisional</button>
        </div>
        <div class="urutkan">
            <h2 id="judul-kategori">Roti</h2>
            <select id="urut" class="sortby" name>
                <option value="az">Name (A-Z)</option>
                <option value="za">Name (Z-A)</option>
            </select>
        </div>
        <?php foreach ($produkPerKategori as $kunci => $daftar): ?>
        <div class="listproduk" data-kategori="<?= h($kunci) ?>">
            <?php foreach ($daftar as $p): ?>
            <div class="boxproduk" data-deskripsi="<?= h($p['deskripsi']) ?>">
                <a class="linkproduk">
                    <img src="<?= h(url_gambar($p['gambar'])) ?>" alt="<?= h($p['nama_produk']) ?>">
                    <p><?= h($p['nama_produk']) ?></p>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
        <div id="modal" class="modal">
            <div class="modal-isi">
                <button type="button" id="modal-tutup" class="modal-tutup" aria-label="Tutup">&times;</button>
                <div class="modal-bingkai">
                    <img id="modal-gambar" src="" alt="">
                    <div class="modal-teks">
                        <h2 id="modal-nama"></h2>
                        <p id="modal-deskripsi"></p>
                    </div>
                </div>
            </div>
        </div>
        <script src="script/navbar.js"></script>
        <script src="script/produk.js"></script>
    </body>
</html>
