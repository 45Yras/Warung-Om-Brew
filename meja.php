<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);
$judul = "Kelola Meja";

$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $koneksi->prepare("SELECT * FROM meja WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

$meja_list = $koneksi->query("SELECT * FROM meja ORDER BY nomor_meja+0, nomor_meja")->fetchAll(PDO::FETCH_ASSOC);

// URL dasar untuk link pesan per meja (otomatis menyesuaikan folder/domain)
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/');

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

    <div class="row g-3">
        <div class="col-lg-4 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-<?= $edit_data ? 'pen' : 'plus' ?>"></i>
                    <?= $edit_data ? 'Edit Meja' : 'Tambah Meja' ?>
                </h6>
                <form action="meja_simpan.php" method="POST">
                    <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
                    <div class="mb-2">
                        <label class="form-label">Nomor / Nama Meja</label>
                        <input type="text" name="nomor_meja" class="form-control" required placeholder="Contoh: 1, 2, VIP-1"
                               value="<?= htmlspecialchars($edit_data['nomor_meja'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan (opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Dekat Jendela"
                               value="<?= htmlspecialchars($edit_data['keterangan'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Aktif" <?= (($edit_data['status'] ?? '')=='Aktif')?'selected':'' ?>>Aktif</option>
                            <option value="Nonaktif" <?= (($edit_data['status'] ?? '')=='Nonaktif')?'selected':'' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brew flex-fill"><i class="fa-solid fa-save"></i> Simpan</button>
                        <a href="meja.php" class="btn btn-outline-secondary flex-fill">Reset</a>
                    </div>
                </form>
            </div>

            <div class="card p-3 mt-3">
                <h6 class="mb-2"><i class="fa-solid fa-mobile-screen"></i> Link Bawa Pulang / Takeaway</h6>
                <small class="text-muted">Untuk pelanggan yang pesan tanpa duduk di meja (bawa pulang), gunakan link umum ini:</small>
                <code class="d-block bg-light p-2 rounded mt-2" style="word-break:break-all;max-width:100%"><?= htmlspecialchars($base_url) ?>/pesan.php</code>
            </div>
        </div>

        <div class="col-lg-8 col-12">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h6 class="mb-0"><i class="fa-solid fa-table-cells"></i> Daftar Meja & QR Code</h6>
                    <a href="meja_cetak_semua.php" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-print"></i> Cetak Semua QR
                    </a>
                </div>
                <div class="row g-2 g-sm-3">
                    <?php foreach ($meja_list as $m): ?>
                    <?php
                        $link_meja = $base_url . '/pesan.php?meja=' . urlencode($m['nomor_meja']);
                        $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($link_meja);
                    ?>
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="card p-2 text-center h-100 shadow-sm">
                            <img src="<?= htmlspecialchars($qr_url) ?>" alt="QR Meja <?= htmlspecialchars($m['nomor_meja']) ?>" class="img-fluid mx-auto mb-2" style="max-width:110px;width:100%;height:auto;aspect-ratio:1/1;">
                            <b class="d-block text-truncate">Meja <?= htmlspecialchars($m['nomor_meja']) ?></b>
                            <?php if (!empty($m['keterangan'])): ?>
                                <small class="text-muted d-block text-truncate"><?= htmlspecialchars($m['keterangan']) ?></small>
                            <?php endif; ?>
                            <span class="badge bg-<?= $m['status']=='Aktif'?'success':'secondary' ?> my-1"><?= $m['status'] ?></span>
                            <div class="d-flex gap-1 justify-content-center mt-auto pt-1">
                                <a href="meja_cetak.php?id=<?= $m['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary px-2" title="Cetak"><i class="fa-solid fa-print"></i></a>
                                <a href="meja.php?edit=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary px-2" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="meja_hapus.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger px-2" title="Hapus"
                                   onclick="return confirm('Hapus Meja <?= htmlspecialchars($m['nomor_meja']) ?>?')"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($meja_list)): ?>
                        <div class="col-12 text-center text-muted py-4">Belum ada data meja</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
