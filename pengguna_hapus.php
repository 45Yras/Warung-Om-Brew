<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

if (isset($_GET['id']) && $_GET['id'] != $_SESSION['user_id']) {
    $stmt = $koneksi->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: pengguna.php?msg=" . urlencode("Pengguna berhasil dihapus."));
    exit;
}
header("Location: pengguna.php");
exit;
