<?php
session_start();
if (empty($_SESSION['admin_login'])) { header("Location: login.php"); exit; }
require_once __DIR__ . '/../config/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_pesanan'] ?? 0);
    if ($id > 0) {
        try {
            $conn->begin_transaction();

            $kembali = $conn->prepare(
                "UPDATE produk p
                JOIN detail_pesanan d ON d.id_produk = p.id_produk
                JOIN pesanan s ON s.id_pesanan = d.id_pesanan
                SET p.stok = p.stok + d.jumlah
                WHERE s.id_pesanan = ? AND s.status IN ('baru','diproses','siap')"
            );
            $kembali->bind_param('i', $id);
            $kembali->execute();

            $hapus = $conn->prepare("DELETE FROM pesanan WHERE id_pesanan = ?");
            $hapus->bind_param('i', $id);
            $hapus->execute();

            $conn->commit();
        } catch (Throwable $e) {
            try { $conn->rollback(); } catch (Throwable $x) {}
            error_log('hapus_pesanan: ' . $e->getMessage());
        }
    }
}
header("Location: pesanan.php");
exit;