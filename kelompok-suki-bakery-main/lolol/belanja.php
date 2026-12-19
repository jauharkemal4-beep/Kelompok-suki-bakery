<?php require_once __DIR__ . '/ambil_produk.php'; ?>
<?php /** @var array $produkPerKategori */ ?>
<!DOCTYPE html>
<html>
    <head><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Halaman Produk</title>
        <link rel="stylesheet" href="style/belanja.css">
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
                <button type="button" id="btnBukaKeranjang" class="keranjang-sosmed" aria-label="Keranjang">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
                    </svg>
                    <span id="jumlahKeranjangAtas" class="badge-keranjang">0</span>
                </button>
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
        </div>
        <?php foreach ($produkPerKategori as $kunci => $daftar): ?>
        <div class="listproduk" data-kategori="<?= h($kunci) ?>">
            <?php foreach ($daftar as $p): ?>
            <div class="boxproduk" data-nama="<?= h($p['nama_produk']) ?>" data-harga="<?= (int)round($p['harga']) ?>">
                <a class="linkproduk">
                    <img src="<?= h(url_gambar($p['gambar'])) ?>" alt="<?= h($p['nama_produk']) ?>">
                    <p><?= h($p['nama_produk']) ?></p>
                </a>
                <p class="harga-produk"><?= format_rp($p['harga']) ?></p>
                <div class="aksi-produk">
                    <button type="button" class="btn-tambah">+ Keranjang</button>
                    <div class="atur-jumlah sembunyi">
                        <button type="button" class="btn-kurang">-</button>
                        <span class="jumlah-item">0</span>
                        <button type="button" class="btn-plus">+</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <?php endforeach; ?>

        <div id="barKeranjang" class="bar-keranjang sembunyi">
            <div class="bar-keranjang-info">
                <span id="barJumlahItem">0 Produk</span>
                <strong id="barTotalHarga">Rp 0</strong>
            </div>
            <button type="button" id="btnBarOrder" class="bar-keranjang-btn">Lihat Keranjang &amp; Order</button>
        </div>

        <div id="panelKeranjang" class="overlay-keranjang sembunyi">
            <div class="kotak-keranjang">
                <div class="kepala-keranjang">
                    <h3>Keranjang Belanja</h3>
                    <button type="button" id="btnTutupKeranjang" class="btn-tutup">&times;</button>
                </div>

                <div id="isiKeranjangPanel" class="grid-keranjang">
                    <div class="kolom-daftar">
                        <div class="subjudul-keranjang">
                            <span>Daftar Produk (<span id="jumlahItemModal">0</span>)</span>
                            <button type="button" id="btnKosongkan" class="btn-kosongkan">Kosongkan</button>
                        </div>
                        <div id="daftarKeranjang" class="daftar-keranjang"></div>
                    </div>

                    <div class="kolom-order">
                        <h4>Order Langsung</h4>
                        <div class="pilih-pengiriman">
                            <button type="button" class="btn-pengiriman aktif" data-kirim="antar">Kirim ke Alamat</button>
                            <button type="button" class="btn-pengiriman" data-kirim="ambil">Ambil di Toko</button>
                        </div>
                        <form id="formOrder" class="form-order">
                            <label for="namaPemesan">Nama Lengkap</label>
                            <input type="text" id="namaPemesan" placeholder="Masukkan nama lengkap" required>

                            <label for="hpPemesan">No. HP / WhatsApp</label>
                            <input type="tel" id="hpPemesan" placeholder="08xxxxxxxxxx" required>

                            <div id="blokAlamat">
                                <label for="alamatPemesan">Alamat Pengiriman</label>
                                <textarea id="alamatPemesan" rows="2" placeholder="Masukkan alamat lengkap pengiriman" required></textarea>
                            </div>

                            <label for="catatanPemesan">Catatan (opsional)</label>
                            <input type="text" id="catatanPemesan" placeholder="Contoh: tanpa plastik / potong roti">

                            <label for="metodeBayar">Metode Pembayaran</label>
                            <select id="metodeBayar">
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                            </select>

                            <div id="infoPembayaran" class="info-pembayaran sembunyi"></div>

                            <div class="ringkasan-bayar">
                                <div class="baris-ringkasan">
                                    <span>Subtotal</span>
                                    <span id="subtotalKeranjang">Rp 0</span>
                                </div>
                                <div class="baris-ringkasan">
                                    <span>Ongkos Kirim</span>
                                    <span id="ongkirKeranjang">Rp 0</span>
                                </div>
                                <div class="baris-ringkasan total-akhir">
                                    <strong>Total Bayar</strong>
                                    <strong id="totalKeranjang">Rp 0</strong>
                                </div>
                            </div>

                            <p id="pesanOrderError" class="pesan-error sembunyi"></p>
                            <button type="submit" id="btnPesanSekarang" class="btn-pesan">Pesan Sekarang</button>
                        </form>
                    </div>
                </div>

                <div id="strukOrder" class="struk-order sembunyi">
                    <h4>Pesanan Berhasil Dibuat</h4>
                    <div id="detailStruk" class="detail-struk"></div>
                    <button type="button" id="btnBelanjaLagi" class="btn-pesan">Belanja Lagi</button>
                </div>
            </div>
        </div>
        <script src="script/navbar.js"></script>
        <script src="script/belanja.js"></script>
    </body>
</html>
