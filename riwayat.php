<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Riwayat Transaksi";

$dari  = $_GET['dari'] ?? date('Y-m-01');
$sampai= $_GET['sampai'] ?? date('Y-m-d');
$cari  = trim($_GET['cari'] ?? '');

$sql = "SELECT t.*, u.nama as nama_kasir FROM transaksi t
        JOIN users u ON u.id = t.id_user
        WHERE DATE(t.tanggal) BETWEEN ? AND ?";
$params = [$dari, $sampai];

if ($cari !== '') {
    $sql .= " AND t.no_transaksi LIKE ?";
    $params[] = "%$cari%";
}
$sql .= " ORDER BY t.tanggal DESC";

$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>
<?php require 'includes/sidebar.php'; ?>
<div class="main-content">
    <?php require 'includes/topbar.php'; ?>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card p-3 mb-3">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= htmlspecialchars($dari) ?>">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= htmlspecialchars($sampai) ?>">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-semibold">No. Transaksi</label>
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="TRX..." value="<?= htmlspecialchars($cari) ?>">
            </div>
            <div class="col-sm-6 col-md-3">
                <button class="btn btn-brew btn-sm w-100 py-1"><i class="fa-solid fa-filter"></i> Filter</button>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <h6 class="mb-3"><i class="fa-solid fa-clock-rotate-left"></i> Daftar Transaksi</h6>
        <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No. Transaksi</th><th>Tanggal</th><th>Kasir</th>
                    <th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($riwayat as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['no_transaksi']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                    <td><?= htmlspecialchars($t['nama_kasir']) ?></td>
                    <td><?= rupiah($t['total']) ?></td>
                    <td><?= htmlspecialchars($t['metode_pembayaran']) ?></td>
                    <td>
                        <span class="badge bg-<?= $t['status']=='Selesai'?'success':'danger' ?>"><?= $t['status'] ?></span>
                    </td>
                    <td>
                        <a href="riwayat_detail.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-info" title="Lihat Detail"><i class="fa-solid fa-eye"></i></a>
                        <a href="struk.php?id=<?= $t['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Struk"><i class="fa-solid fa-print"></i></a>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="riwayat_hapus.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                           onclick="return confirm('Hapus transaksi <?= htmlspecialchars($t['no_transaksi']) ?>? Stok TIDAK akan dikembalikan otomatis.')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($riwayat)): ?>
                <tr><td colspan="7" class="text-center text-muted">Tidak ada transaksi pada rentang tanggal ini</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
