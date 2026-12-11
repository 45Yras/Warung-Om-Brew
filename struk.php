<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

$id = $_GET['id'] ?? 0;

$stmt = $koneksi->prepare("SELECT t.*, u.nama as nama_kasir FROM transaksi t JOIN users u ON u.id = t.id_user WHERE t.id = ?");
$stmt->execute([$id]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

$stmt = $koneksi->prepare("SELECT * FROM transaksi_detail WHERE id_transaksi = ?");
$stmt->execute([$id]);
$detail = $stmt->fetchAll(PDO::FETCH_ASSOC);

$profil = $koneksi->query("SELECT * FROM profil_umkm LIMIT 1")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - <?= htmlspecialchars($transaksi['no_transaksi']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f5f2ee; padding: 30px 12px; font-family: 'Courier New', monospace; margin: 0; }
        .struk { max-width: 320px; width: 100%; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,.1); box-sizing: border-box; }
        .struk hr { border-top: 1px dashed #999; }
        .struk table { width: 100%; font-size: 13px; }
        .center { text-align: center; }
        @media print { .no-print { display:none; } body { background:#fff; padding:0; } }
        @media (max-width: 480px) { body { padding: 15px 10px; } .struk { padding: 15px; } }
    </style>
</head>
<body>
<div class="struk">
    <div class="center">
        <h5 class="mb-0"><?= htmlspecialchars($profil['nama_umkm'] ?? 'Warung Om Brew') ?></h5>
        <small><?= htmlspecialchars($profil['alamat'] ?? '') ?></small><br>
        <small><?= htmlspecialchars($profil['no_whatsapp'] ?? '') ?></small>
    </div>
    <hr>
    <table>
        <tr><td>No. Transaksi</td><td>: <?= htmlspecialchars($transaksi['no_transaksi']) ?></td></tr>
        <tr><td>Tanggal</td><td>: <?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])) ?></td></tr>
        <tr><td>Kasir</td><td>: <?= htmlspecialchars($transaksi['nama_kasir']) ?></td></tr>
    </table>
    <hr>
    <table>
        <?php foreach ($detail as $d): ?>
        <tr>
            <td colspan="2"><?= htmlspecialchars($d['nama_produk']) ?></td>
        </tr>
        <tr>
            <td><?= (int)$d['qty'] ?> x <?= number_format($d['harga'],0,',','.') ?></td>
            <td class="text-end"><?= number_format($d['subtotal'],0,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <hr>
    <table>
        <tr><td>Subtotal</td><td class="text-end"><?= number_format($transaksi['subtotal'],0,',','.') ?></td></tr>
        <tr><td>Diskon</td><td class="text-end"><?= number_format($transaksi['diskon'],0,',','.') ?></td></tr>
        <tr><td><b>Total</b></td><td class="text-end"><b><?= number_format($transaksi['total'],0,',','.') ?></b></td></tr>
        <tr><td>Bayar (<?= htmlspecialchars($transaksi['metode_pembayaran']) ?>)</td><td class="text-end"><?= number_format($transaksi['uang_dibayar'],0,',','.') ?></td></tr>
        <tr><td>Kembalian</td><td class="text-end"><?= number_format($transaksi['kembalian'],0,',','.') ?></td></tr>
    </table>
    <hr>
    <div class="center">
        <small>Terima kasih atas kunjungan Anda!</small>
    </div>
    <div class="center mt-3 no-print">
        <button class="btn btn-brew btn-sm" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak Struk</button>
        <a href="kasir.php" class="btn btn-outline-secondary btn-sm">Transaksi Baru</a>
    </div>
</div>
</body>
</html>
