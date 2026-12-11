<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

if (isset($_GET['id'])) {
    $stmt = $koneksi->prepare("DELETE FROM transaksi WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: riwayat.php?msg=" . urlencode("Transaksi berhasil dihapus."));
    exit;
}
header("Location: riwayat.php");
exit;
