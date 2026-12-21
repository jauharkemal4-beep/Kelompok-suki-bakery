<?php

function tema_css() { ?>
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

.alert { padding: 12px 16px; margin-bottom: 18px; font-size: 14px; }
.alert.ok { background: #1f3a26; color: #8be3a1; border: 1px solid #2f6b3f; }
.alert.err { background: #3d1f1f; color: #ff9c9c; border: 1px solid #7a3333; }

.toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 20px; }
.chip { padding: 9px 16px; background: #2e2e2e; color: #ddd; text-decoration: none; font-size: 14px; }
.chip:hover { background: #444; }
.chip.active { background: #ffcc33; color: #171717; font-weight: bold; }
.toolbar .spacer { flex: 1; }

.btn { display: inline-block; padding: 9px 16px; border: 0; background: #ffcc33; color: #171717; font-weight: bold; font-size: 14px; text-decoration: none; cursor: pointer; }
.btn:hover { background: #ffd966; }
.btn.kecil { padding: 7px 12px; font-size: 13px; }
.btn.abu { background: #3a3a3a; color: #eee; font-weight: normal; }
.btn.abu:hover { background: #4a4a4a; }
.btn.bahaya { background: #7a2d2d; color: #fff; font-weight: normal; }
.btn.bahaya:hover { background: #a03a3a; }

table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #444; vertical-align: middle; }
th { color: #ffcc33; white-space: nowrap; }
td { color: #ddd; }
td img { width: 60px; height: 60px; object-fit: cover;  display: block; background: #333; }
.aksi { display: flex; gap: 8px; align-items: center; }
.aksi form { margin: 0; }
.badge { display: inline-block; padding: 4px 10px; font-size: 12px; font-weight: bold; }
.badge.hijau { background: #1f3a26; color: #8be3a1; }
.badge.abu { background: #3a3a3a; color: #bbb; }
.badge.kuning { background: #4a3d12; color: #ffcc33; margin-left: 6px; }
.stok-habis { color: #ff9c9c; font-weight: bold; }

.form-produk { max-width: 560px; }
.field { margin-bottom: 18px; }
.field > label:not(.cek) { display: block; margin-bottom: 7px; color: #ffcc33; font-size: 14px; }
.field input[type=text], .field input[type=number], .field select, .field textarea {
    width: 100%; padding: 11px 12px; background: #171717; color: #fff; border: 1px solid #444; font-size: 15px;
}
.field input:focus, .field select:focus, .field textarea:focus { outline: 0; border-color: #ffcc33; }
.field input[type=file] { color: #ccc; font-size: 14px; }
.field .cek { display: flex; align-items: center; gap: 8px; color: #ddd; margin-bottom: 8px; cursor: pointer; }
.cek input { width: 18px; height: 18px; accent-color: #ffcc33; }
.foto-sekarang { margin-top: 10px; }
.foto-sekarang img { width: 110px; height: 110px; object-fit: cover; display: block; }
.foto-sekarang small { color: #999; }
.form-aksi { display: flex; gap: 10px; margin-top: 24px; }

.menu-toggle { display: none; position: fixed; top: 12px; left: 12px; z-index: 30; width: 42px; height: 42px; border: 0; border-radius: 8px; background: #ffcc33; color: #171717; font-size: 22px; cursor: pointer; }
@media (max-width: 800px) {
    .menu-toggle { display: block; }
    .sidebar { position: fixed; top: 0; left: 0; width: 245px; height: 100vh; padding-top: 70px; z-index: 20; transform: translateX(-100%); transition: transform .25s; overflow-y: auto; }
    .sidebar.buka { transform: none; }
    .main { margin-left: 0; padding: 70px 16px 20px; }
}
</style>
<?php }

function tema_sidebar($aktif) {
    $menu = ['dashboard' => 'Dashboard', 'produk' => 'Produk', 'pesanan' => 'Pesanan', 'pelanggan' => 'Pelanggan'];
    ?>
<button class="menu-toggle" id="menuToggle" aria-label="Menu">&#9776;</button>
<div class="sidebar">
    <div class="logo">K1 Bakery.</div>
    <p>MENU UTAMA</p>
    <?php foreach ($menu as $file => $nama): ?>
        <a href="<?= $file ?>.php" class="<?= $aktif === $file ? 'active' : '' ?>"><?= $nama ?></a>
    <?php endforeach; ?>
    <p>LAINNYA</p>
    <a href="logout.php">Logout</a>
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
<?php }