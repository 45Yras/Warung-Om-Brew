<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

$id = $_GET['id'] ?? 0;

$stmt = $koneksi->prepare("SELECT * FROM pesanan_online WHERE id = ?");
$stmt->execute([$id]);
$pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

if ($pesanan && $pesanan['status'] === 'Menunggu') {
    $stmt = $koneksi->prepare("UPDATE pesanan_online SET status = 'Ditolak' WHERE id = ?");
    $stmt->execute([$id]);
    $pesan = "Pesanan " . $pesanan['no_pesanan'] . " berhasil ditolak.";
} else {
    $pesan = "Pesanan tidak ditemukan atau sudah diproses.";
}

header("Location: pesanan_masuk.php?msg=" . urlencode($pesan));
exit;
