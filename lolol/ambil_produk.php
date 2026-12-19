<?php
require_once __DIR__ . '/../kelompok-suki-bakery-main/config/koneksi.php';

function h($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }

$PETA_KATEGORI = [
    'roti'                => 'roti',
    'kue'                 => 'kue',
    'pastry'              => 'pastry',
    'jajanan-tradisional' => 'jajanan',
];

$produkPerKategori = ['roti' => [], 'kue' => [], 'pastry' => [], 'jajanan' => []];

$hasil = $conn->query(
    "SELECT p.*, k.slug AS slug_kategori
    FROM produk p
    JOIN kategori k ON k.id_kategori = p.id_kategori
    WHERE p.tersedia = 1
    ORDER BY p.id_produk"
);

while ($r = $hasil->fetch_assoc()) {
    $kunci = $PETA_KATEGORI[$r['slug_kategori']] ?? null;
    if ($kunci !== null) {
        $produkPerKategori[$kunci][] = $r;
    }
}

function url_gambar($g) { return 'images/' . basename((string)$g); }
function format_rp($angka) { return 'Rp ' . number_format((float)$angka, 0, ',', '.'); }