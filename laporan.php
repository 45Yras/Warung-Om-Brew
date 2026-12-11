<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Laporan Penjualan";

$periode = $_GET['periode'] ?? 'harian';

switch ($periode) {
    case 'mingguan':
        $dari = date('Y-m-d', strtotime('monday this week'));
        $sampai = date('Y-m-d', strtotime('sunday this week'));
        $label_periode = "Minggu ini (" . date('d/m/Y', strtotime($dari)) . " - " . date('d/m/Y', strtotime($sampai)) . ")";
        break;
    case 'bulanan':
        $dari = date('Y-m-01');
        $sampai = date('Y-m-t');
        $label_periode = "Bulan " . date('F Y');
        break;
    case 'tahunan':
        $dari = date('Y-01-01');
        $sampai = date('Y-12-31');
        $label_periode = "Tahun " . date('Y');
        break;
    default:
        $periode = 'harian';
        $dari = date('Y-m-d');
        $sampai = date('Y-m-d');
        $label_periode = "Hari ini (" . date('d/m/Y') . ")";
}

// Bisa juga custom rentang tanggal
if (!empty($_GET['dari']) && !empty($_GET['sampai'])) {
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $periode = 'custom';
    $label_periode = date('d/m/Y', strtotime($dari)) . " - " . date('d/m/Y', strtotime($sampai));
}

$stmt = $koneksi->prepare("SELECT COUNT(*) as jml_transaksi, COALESCE(SUM(total),0) as total_pendapatan
                            FROM transaksi WHERE DATE(tanggal) BETWEEN ? AND ? AND status='Selesai'");
$stmt->execute([$dari, $sampai]);
$ringkasan = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $koneksi->prepare("SELECT COALESCE(SUM(td.qty),0) as jml FROM transaksi_detail td
                            JOIN transaksi t ON t.id = td.id_transaksi
                            WHERE DATE(t.tanggal) BETWEEN ? AND ? AND t.status='Selesai'");
$stmt->execute([$dari, $sampai]);
$produk_terjual = $stmt->fetch(PDO::FETCH_ASSOC)['jml'];

$stmt = $koneksi->prepare("SELECT metode_pembayaran, COALESCE(SUM(total),0) as total FROM transaksi
                            WHERE DATE(tanggal) BETWEEN ? AND ? AND status='Selesai'
                            GROUP BY metode_pembayaran");
$stmt->execute([$dari, $sampai]);
$rekap_bayar_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$metode_semua = ['Tunai','QRIS','Transfer','E-Wallet'];
$rekap_bayar = [];
foreach ($metode_semua as $m) $rekap_bayar[$m] = $rekap_bayar_raw[$m] ?? 0;

// Produk terlaris
$stmt = $koneksi->prepare("SELECT td.nama_produk, SUM(td.qty) as total_qty, SUM(td.subtotal) as total_jual
                            FROM transaksi_detail td JOIN transaksi t ON t.id = td.id_transaksi
                            WHERE DATE(t.tanggal) BETWEEN ? AND ? AND t.status='Selesai'
                            GROUP BY nama_produk ORDER BY total_qty DESC LIMIT 5");
$stmt->execute([$dari, $sampai]);
$produk_terlaris = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>
<?php require 'includes/sidebar.php'; ?>
<div class="main-content">
    <?php require 'includes/topbar.php'; ?>

    <div class="card p-3 mb-3 no-print">
        <div class="d-flex flex-wrap gap-2 mb-2">
            <a href="laporan.php?periode=harian" class="btn btn-sm <?= $periode=='harian'?'btn-brew':'btn-outline-secondary' ?>">Harian</a>
            <a href="laporan.php?periode=mingguan" class="btn btn-sm <?= $periode=='mingguan'?'btn-brew':'btn-outline-secondary' ?>">Mingguan</a>
            <a href="laporan.php?periode=bulanan" class="btn btn-sm <?= $periode=='bulanan'?'btn-brew':'btn-outline-secondary' ?>">Bulanan</a>
            <a href="laporan.php?periode=tahunan" class="btn btn-sm <?= $periode=='tahunan'?'btn-brew':'btn-outline-secondary' ?>">Tahunan</a>
        </div>
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-sm-5 col-md-4">
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= htmlspecialchars($dari) ?>">
            </div>
            <div class="col-sm-5 col-md-4">
                <label class="form-label small">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= htmlspecialchars($sampai) ?>">
            </div>
            <div class="col-sm-2 col-md-2">
                <button class="btn btn-sm btn-outline-primary w-100 py-1">Terapkan</button>
            </div>
        </form>
    </div>

    <div class="card p-3 p-sm-4" id="areaCetak">
        <div class="text-center mb-3">
            <h5 class="mb-0 fw-bold">LAPORAN PENJUALAN WARUNG "OM BREW"</h5>
            <small class="text-muted">Periode: <?= htmlspecialchars($label_periode) ?></small>
        </div>
        <hr>
        <div class="row text-center mb-3 g-2">
            <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                <small class="text-muted d-block">Jumlah Transaksi</small>
                <h5 class="mb-0 fw-bold"><?= (int)$ringkasan['jml_transaksi'] ?> transaksi</h5>
            </div>
            <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                <small class="text-muted d-block">Produk Terjual</small>
                <h5 class="mb-0 fw-bold"><?= (int)$produk_terjual ?> produk</h5>
            </div>
            <div class="col-12 col-sm-4">
                <small class="text-muted d-block">Total Pendapatan</small>
                <h5 class="mb-0 fw-bold text-brew"><?= rupiah($ringkasan['total_pendapatan']) ?></h5>
            </div>
        </div>
        <hr>
        <h6 class="fw-bold mb-2">Rekap Pembayaran</h6>
        <div style="max-width: 440px;" class="mb-3">
            <table class="table table-sm align-middle mb-0">
                <?php $grand_total = 0; foreach ($rekap_bayar as $metode => $total): $grand_total += $total; ?>
                <tr><td><?= $metode ?></td><td class="text-end fw-semibold"><?= rupiah($total) ?></td></tr>
                <?php endforeach; ?>
                <tr class="border-top fw-bold"><td>TOTAL</td><td class="text-end text-brew"><?= rupiah($grand_total) ?></td></tr>
            </table>
        </div>

        <h6 class="mt-3 fw-bold mb-2">Produk Terlaris</h6>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light"><tr><th>Produk</th><th class="text-center">Qty Terjual</th><th class="text-end">Total Penjualan</th></tr></thead>
                <tbody>
                <?php foreach ($produk_terlaris as $p): ?>
                    <tr><td><?= htmlspecialchars($p['nama_produk']) ?></td><td class="text-center"><?= (int)$p['total_qty'] ?></td><td class="text-end fw-semibold"><?= rupiah($p['total_jual']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (empty($produk_terlaris)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data pada periode ini</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4 no-print">
            <button class="btn btn-brew" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak Laporan</button>
            <a href="laporan_export_csv.php?dari=<?= $dari ?>&sampai=<?= $sampai ?>" class="btn btn-outline-success">
                <i class="fa-solid fa-file-excel"></i> Export Excel (CSV)
            </a>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
