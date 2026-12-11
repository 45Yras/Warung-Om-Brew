<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Pesanan Masuk";

$status_filter = $_GET['status'] ?? 'Menunggu';

$sql = "SELECT * FROM pesanan_online";
$params = [];
if (in_array($status_filter, ['Menunggu','Dikonfirmasi','Ditolak'])) {
    $sql .= " WHERE status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY created_at DESC";

$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$pesanan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil detail semua pesanan sekaligus (untuk ditampilkan per baris)
$detail_semua = [];
if (!empty($pesanan_list)) {
    $ids = array_column($pesanan_list, 'id');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $koneksi->prepare("SELECT * FROM pesanan_online_detail WHERE id_pesanan IN ($in)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $d) {
        $detail_semua[$d['id_pesanan']][] = $d;
    }
}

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
        <div class="d-flex flex-wrap gap-2">
            <a href="pesanan_masuk.php?status=Menunggu" class="btn btn-sm <?= $status_filter=='Menunggu'?'btn-brew':'btn-outline-secondary' ?>">Menunggu</a>
            <a href="pesanan_masuk.php?status=Dikonfirmasi" class="btn btn-sm <?= $status_filter=='Dikonfirmasi'?'btn-brew':'btn-outline-secondary' ?>">Dikonfirmasi</a>
            <a href="pesanan_masuk.php?status=Ditolak" class="btn btn-sm <?= $status_filter=='Ditolak'?'btn-brew':'btn-outline-secondary' ?>">Ditolak</a>
            <a href="pesanan_masuk.php?status=semua" class="btn btn-sm <?= $status_filter=='semua'?'btn-brew':'btn-outline-secondary' ?>">Semua</a>
        </div>
    </div>

    <div class="row g-3">
        <?php if (empty($pesanan_list)): ?>
            <div class="col-12">
                <div class="card p-4 text-center text-muted">Tidak ada pesanan pada status ini.</div>
            </div>
        <?php endif; ?>

        <?php foreach ($pesanan_list as $p): ?>
        <div class="col-lg-6 col-12">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <b><?= htmlspecialchars($p['no_pesanan']) ?></b><br>
                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-<?= $p['status']=='Menunggu'?'warning text-dark':($p['status']=='Dikonfirmasi'?'success':'danger') ?>">
                            <?= htmlspecialchars($p['status']) ?>
                        </span><br>
                        <span class="badge bg-dark mt-1">
                            <i class="fa-solid fa-<?= !empty($p['meja']) ? 'chair' : 'bag-shopping' ?>"></i>
                            <?= !empty($p['meja']) ? 'Meja ' . htmlspecialchars($p['meja']) : 'Bawa Pulang' ?>
                        </span>
                    </div>
                </div>
                <p class="mb-1"><b>Nama:</b> <?= htmlspecialchars($p['nama_pelanggan']) ?></p>
                <p class="mb-2"><b>Metode:</b> <?= htmlspecialchars($p['metode_pembayaran']) ?></p>

                <ul class="list-unstyled small mb-2">
                    <?php foreach ($detail_semua[$p['id']] ?? [] as $d): ?>
                        <li><?= htmlspecialchars($d['nama_produk']) ?> x<?= (int)$d['qty'] ?> — <?= rupiah($d['subtotal']) ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex justify-content-between border-top pt-2 mb-2">
                    <span>Total</span><b><?= rupiah($p['total']) ?></b>
                </div>

                <?php if ($p['status'] === 'Menunggu'): ?>
                <div class="d-flex gap-2">
                    <a href="pesanan_konfirmasi.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-brew flex-fill"
                       onclick="return confirm('Konfirmasi pesanan <?= htmlspecialchars($p['no_pesanan']) ?>? Stok akan otomatis berkurang.')">
                       <i class="fa-solid fa-check"></i> Konfirmasi
                    </a>
                    <a href="pesanan_tolak.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger flex-fill"
                       onclick="return confirm('Tolak pesanan <?= htmlspecialchars($p['no_pesanan']) ?>?')">
                       <i class="fa-solid fa-xmark"></i> Tolak
                    </a>
                </div>
                <?php elseif ($p['status'] === 'Dikonfirmasi' && $p['id_transaksi']): ?>
                    <a href="struk.php?id=<?= $p['id_transaksi'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="fa-solid fa-print"></i> Lihat Struk
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
