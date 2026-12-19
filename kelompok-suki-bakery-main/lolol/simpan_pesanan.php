<?php
date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/../config/koneksi.php';

const ONGKIR_ANTAR = 10000;

function balas($data, $kode = 200) {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}
function gagal($pesan, $kode = 400) {
    balas(['ok' => false, 'pesan' => $pesan], $kode);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    gagal('Metode tidak diizinkan.', 405);
}

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) {
    gagal('Data pesanan tidak valid.');
}

$nama    = trim((string)($in['nama'] ?? ''));
$hp      = trim((string)($in['hp'] ?? ''));
$alamat  = trim((string)($in['alamat'] ?? ''));
$catatan = trim((string)($in['catatan'] ?? ''));
$kirim   = (($in['kirim'] ?? '') === 'antar') ? 'antar' : 'ambil_di_toko';
$items   = $in['items'] ?? [];

$PETA_BAYAR = [
    'Transfer Bank'         => 'transfer',
    'COD (Bayar di Tempat)' => 'tunai',
    'QRIS'                  => 'qris',
];
$bayar = $PETA_BAYAR[$in['bayar'] ?? ''] ?? null;

if ($nama === '' || mb_strlen($nama) > 100)             gagal('Nama wajib diisi (maksimal 100 huruf).');
if (!preg_match('/^[0-9+\-\s]{8,20}$/', $hp))           gagal('No. HP tidak valid.');
if ($kirim === 'antar' && $alamat === '')               gagal('Alamat pengiriman wajib diisi.');
if (mb_strlen($alamat) > 500 || mb_strlen($catatan) > 500) gagal('Alamat atau catatan terlalu panjang.');
if ($bayar === null)                                    gagal('Metode pembayaran tidak valid.');
if (!is_array($items) || count($items) === 0 || count($items) > 100) gagal('Keranjang kosong.');

$jumlahPerNama = [];
foreach ($items as $it) {
    $n = trim((string)($it['nama'] ?? ''));
    $j = (int)($it['jumlah'] ?? 0);
    if ($n === '' || $j < 1 || $j > 99) gagal('Data produk di keranjang tidak valid.');
    $jumlahPerNama[$n] = ($jumlahPerNama[$n] ?? 0) + $j;
}

try {
    $conn->begin_transaction();

    $cari = $conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE nama_produk = ? AND tersedia = 1 LIMIT 1 FOR UPDATE");
    $baris = [];
    $subtotal = 0;
    foreach ($jumlahPerNama as $n => $j) {
        $cari->bind_param('s', $n);
        $cari->execute();
        $p = $cari->get_result()->fetch_assoc();
        if (!$p) {
            $conn->rollback();
            gagal('Produk "' . $n . '" sudah tidak tersedia. Hapus dari keranjang lalu coba lagi.');
        }
        $harga = (float)$p['harga'];
        $baris[] = ['id' => (int)$p['id_produk'], 'nama' => $p['nama_produk'], 'harga' => $harga, 'jumlah' => $j, 'sub' => $harga * $j];
        $subtotal += $harga * $j;
                if ((int)$p['stok'] < $j) {
            $conn->rollback();
            gagal('Stok "' . $p['nama_produk'] . '" tinggal ' . (int)$p['stok'] . '. Kurangi jumlahnya ya.');
        }
    }

    $ongkir = ($kirim === 'antar') ? ONGKIR_ANTAR : 0;
    $total  = $subtotal + $ongkir;
    $alamatDb = ($kirim === 'antar') ? $alamat : null;
    $catatanDb = ($catatan !== '') ? $catatan : null;

    $idPesanan = 0; $kode = '';
    for ($coba = 0; $coba < 5 && !$idPesanan; $coba++) {
        $awal = 'K1-' . date('Ymd') . '-';
        $q = $conn->prepare("SELECT COUNT(*) FROM pesanan WHERE kode_pesanan LIKE ?");
        $like = $awal . '%';
        $q->bind_param('s', $like);
        $q->execute();
        $urut = (int)$q->get_result()->fetch_row()[0] + 1 + $coba;
        $kode = $awal . sprintf('%03d', $urut);

        try {
            $ins = $conn->prepare("INSERT INTO pesanan (kode_pesanan, nama_pembeli, no_hp, alamat, metode_ambil, catatan, total_harga, metode_bayar) VALUES (?,?,?,?,?,?,?,?)");
            $ins->bind_param('ssssssds', $kode, $nama, $hp, $alamatDb, $kirim, $catatanDb, $total, $bayar);
            $ins->execute();
            $idPesanan = $conn->insert_id;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() != 1062) throw $e;
        }
    }
    if (!$idPesanan) throw new Exception('Gagal membuat kode pesanan.');
    $kurangi = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?");
    foreach ($baris as $b) {
        $kurangi->bind_param('iii', $b['jumlah'], $b['id'], $b['jumlah']);
        $kurangi->execute();
    }

    $conn->commit();
    balas(['ok' => true, 'kode' => $kode, 'subtotal' => $subtotal, 'ongkir' => $ongkir, 'total' => $total]);

} catch (Throwable $e) {
    try { $conn->rollback(); } catch (Throwable $x) {}
    error_log('simpan_pesanan: ' . $e->getMessage());
    gagal('Pesanan gagal disimpan. Silakan coba lagi.', 500);
}