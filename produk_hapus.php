<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

if (isset($_GET['id'])) {
    try {
        $stmt = $koneksi->prepare("DELETE FROM produk WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $pesan = "Produk berhasil dihapus.";
    } catch (PDOException $e) {
        $pesan = "Produk tidak bisa dihapus karena masih memiliki riwayat transaksi.";
    }
    header("Location: produk.php?msg=" . urlencode($pesan));
    exit;
}
header("Location: produk.php");
exit;
