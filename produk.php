<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Data Produk";

$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

$produk_list = $koneksi->query("SELECT * FROM produk ORDER BY kategori, nama_produk")->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>
<?php require 'includes/sidebar.php'; ?>
<div class="main-content">
    <?php require 'includes/topbar.php'; ?>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-4 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-<?= $edit_data ? 'pen' : 'plus' ?>"></i>
                    <?= $edit_data ? 'Edit Produk' : 'Tambah Produk' ?>
                </h6>
                <form action="produk_simpan.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                        <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($edit_data['foto']) ?>">
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label">Kode Produk</label>
                        <input type="text" name="kode_produk" class="form-control" required
                               value="<?= htmlspecialchars($edit_data['kode_produk'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required
                               value="<?= htmlspecialchars($edit_data['nama_produk'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Makanan" <?= (($edit_data['kategori'] ?? '')=='Makanan')?'selected':'' ?>>Makanan</option>
                            <option value="Minuman" <?= (($edit_data['kategori'] ?? '')=='Minuman')?'selected':'' ?>>Minuman</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Harga</label>
                        <input type="number" step="1" name="harga" class="form-control" required
                               value="<?= htmlspecialchars($edit_data['harga'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" required
                               value="<?= htmlspecialchars($edit_data['stok'] ?? '0') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Porsi / Gelas / Pcs"
                               value="<?= htmlspecialchars($edit_data['satuan'] ?? 'Porsi') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Foto Produk</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <?php if (!empty($edit_data['foto'])): ?>
                            <small class="text-muted">File saat ini: <?= htmlspecialchars($edit_data['foto']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Produk</label>
                        <select name="status" class="form-select">
                            <option value="Aktif" <?= (($edit_data['status'] ?? '')=='Aktif')?'selected':'' ?>>Aktif</option>
                            <option value="Nonaktif" <?= (($edit_data['status'] ?? '')=='Nonaktif')?'selected':'' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brew flex-fill">
                            <i class="fa-solid fa-save"></i> Simpan
                        </button>
                        <a href="produk.php" class="btn btn-outline-secondary flex-fill">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-boxes-stacked"></i> Daftar Produk (Stok)</h6>
                <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Foto</th><th>Kode</th><th>Produk</th><th>Kategori</th>
                            <th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($produk_list as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['foto']) && file_exists('assets/img/produk/' . $p['foto'])): ?>
                                    <img src="assets/img/produk/<?= htmlspecialchars($p['foto']) ?>" style="width:45px;height:45px;object-fit:cover;border-radius:6px">
                                <?php else: ?>
                                    <div class="text-center text-muted" style="width:45px;height:45px;line-height:45px;background:#f1f1f1;border-radius:6px">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['kode_produk']) ?></td>
                            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><span class="badge bg-<?= $p['kategori']=='Makanan'?'warning text-dark':'info' ?>"><?= $p['kategori'] ?></span></td>
                            <td><?= rupiah($p['harga']) ?></td>
                            <td>
                                <?= (int)$p['stok'] ?> <?= htmlspecialchars($p['satuan']) ?>
                                <?php if ($p['stok'] <= 5): ?>
                                    <span class="badge bg-danger">Menipis</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-<?= $p['status']=='Aktif'?'success':'secondary' ?>"><?= $p['status'] ?></span></td>
                            <td>
                                <a href="produk.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                <a href="produk_hapus.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus produk <?= htmlspecialchars($p['nama_produk']) ?>?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($produk_list)): ?>
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data produk</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>