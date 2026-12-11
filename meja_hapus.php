<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

if (isset($_GET['id'])) {
    $stmt = $koneksi->prepare("DELETE FROM meja WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: meja.php?msg=" . urlencode("Meja berhasil dihapus."));
    exit;
}
header("Location: meja.php");
exit;
