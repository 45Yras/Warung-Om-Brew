<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

header('Content-Type: application/json');

$jumlah = (int) $koneksi->query("SELECT COUNT(*) FROM pesanan_online WHERE status='Menunggu'")->fetchColumn();

$stmt = $koneksi->query("SELECT no_pesanan, nama_pelanggan, meja, total, created_at
                          FROM pesanan_online WHERE status='Menunggu'
                          ORDER BY created_at DESC LIMIT 5");
$terbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'jumlah'  => $jumlah,
    'terbaru' => $terbaru
]);
exit;
