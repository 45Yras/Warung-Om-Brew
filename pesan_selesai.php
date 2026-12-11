<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
// Halaman publik, tidak perlu login

$id = $_GET['id'] ?? 0;

$stmt = $koneksi->prepare("SELECT * FROM pesanan_online WHERE id = ?");
$stmt->execute([$id]);
$pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pesanan) {
    die("Pesanan tidak ditemukan. <a href='pesan.php'>Kembali ke menu</a>");
}

$stmt = $koneksi->prepare("SELECT * FROM pesanan_online_detail WHERE id_pesanan = ?");
$stmt->execute([$id]);
$detail = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Terkirim - Warung Om Brew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
</head>
<body style="background:#f5f2ee">
<div class="container py-3 py-sm-5" style="max-width:480px">
    <div class="card p-3 p-sm-4 text-center shadow-sm">
        <i class="fa-solid fa-circle-check fa-4x text-success mb-3"></i>
        <h5>Pesanan Anda Berhasil Dikirim!</h5>
        <p class="text-muted">Nomor pesanan Anda:</p>
        <h3 class="mb-3" style="color:var(--brew-orange)"><?= htmlspecialchars($pesanan['no_pesanan']) ?></h3>

        <table class="table table-sm text-start">
            <?php foreach ($detail as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['nama_produk']) ?> x<?= (int)$d['qty'] ?></td>
                <td class="text-end"><?= rupiah($d['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="border-top">
                <td><b>Total</b></td>
                <td class="text-end"><b><?= rupiah($pesanan['total']) ?></b></td>
            </tr>
        </table>

        <p class="mb-1"><b>Nama:</b> <?= htmlspecialchars($pesanan['nama_pelanggan']) ?></p>
        <p class="mb-1"><b>Untuk:</b> <?= !empty($pesanan['meja']) ? 'Meja ' . htmlspecialchars($pesanan['meja']) : 'Bawa Pulang / Takeaway' ?></p>
        <p class="mb-3"><b>Metode Pembayaran:</b> <?= htmlspecialchars($pesanan['metode_pembayaran']) ?></p>

        <div class="alert alert-warning py-2">
            Silakan tunjukkan nomor pesanan ini ke kasir untuk verifikasi & pembayaran.
        </div>

        <a href="pesan.php" class="btn btn-brew"><i class="fa-solid fa-plus"></i> Pesan Lagi</a>
    </div>
</div>
</body>
</html>
