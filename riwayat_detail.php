<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Detail Transaksi";

$id = $_GET['id'] ?? 0;
$stmt = $koneksi->prepare("SELECT t.*, u.nama as nama_kasir FROM transaksi t JOIN users u ON u.id = t.id_user WHERE t.id = ?");
$stmt->execute([$id]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    die("Transaksi tidak ditemukan. <a href='riwayat.php'>Kembali</a>");
}

$stmt = $koneksi->prepare("SELECT * FROM transaksi_detail WHERE id_transaksi = ?");
$stmt->execute([$id]);
$detail = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>
<?php require 'includes/sidebar.php'; ?>
<div class="main-content">
    <?php require 'includes/topbar.php'; ?>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0"><i class="fa-solid fa-receipt"></i> Detail Transaksi <?= htmlspecialchars($transaksi['no_transaksi']) ?></h6>
            <a href="riwayat.php" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-12 col-sm-4"><b>Tanggal:</b> <?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])) ?></div>
            <div class="col-12 col-sm-4"><b>Kasir:</b> <?= htmlspecialchars($transaksi['nama_kasir']) ?></div>
            <div class="col-12 col-sm-4"><b>Status:</b> <span class="badge bg-<?= $transaksi['status']=='Selesai'?'success':'danger' ?>"><?= $transaksi['status'] ?></span></div>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($detail as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                        <td><?= rupiah($d['harga']) ?></td>
                        <td class="text-center"><?= (int)$d['qty'] ?></td>
                        <td class="text-end"><?= rupiah($d['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mb-3">
            <div class="col-lg-5 col-md-6 col-12">
                <table class="table table-sm mb-0">
                    <tr><td>Subtotal</td><td class="text-end"><?= rupiah($transaksi['subtotal']) ?></td></tr>
                    <tr><td>Diskon</td><td class="text-end"><?= rupiah($transaksi['diskon']) ?></td></tr>
                    <tr class="fw-bold border-top"><td>Total</td><td class="text-end text-brew"><?= rupiah($transaksi['total']) ?></td></tr>
                    <tr><td>Metode</td><td class="text-end"><?= htmlspecialchars($transaksi['metode_pembayaran']) ?></td></tr>
                    <tr><td>Dibayar</td><td class="text-end"><?= rupiah($transaksi['uang_dibayar']) ?></td></tr>
                    <tr><td>Kembalian</td><td class="text-end"><?= rupiah($transaksi['kembalian']) ?></td></tr>
                </table>
            </div>
        </div>

        <a href="struk.php?id=<?= $transaksi['id'] ?>" target="_blank" class="btn btn-brew"><i class="fa-solid fa-print"></i> Cetak Struk</a>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
