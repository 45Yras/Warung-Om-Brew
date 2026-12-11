<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);
$judul = "Manajemen Pengguna";

$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

$users = $koneksi->query("SELECT * FROM users ORDER BY role, nama")->fetchAll(PDO::FETCH_ASSOC);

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
                <h6 class="mb-3"><i class="fa-solid fa-<?= $edit_data ? 'pen' : 'user-plus' ?>"></i>
                    <?= $edit_data ? 'Edit Pengguna' : 'Tambah Pengguna' ?>
                </h6>
                <form action="pengguna_simpan.php" method="POST">
                    <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($edit_data['nama'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($edit_data['username'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Password <?= $edit_data ? '(kosongkan jika tidak diubah)' : '' ?></label>
                        <input type="password" name="password" class="form-control" <?= $edit_data ? '' : 'required' ?>>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Role / Hak Akses</label>
                        <select name="role" class="form-select">
                            <option value="kasir" <?= (($edit_data['role'] ?? '')=='kasir')?'selected':'' ?>>Kasir</option>
                            <option value="admin" <?= (($edit_data['role'] ?? '')=='admin')?'selected':'' ?>>Admin / Pemilik</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="aktif" <?= (($edit_data['status'] ?? '')=='aktif')?'selected':'' ?>>Aktif</option>
                            <option value="nonaktif" <?= (($edit_data['status'] ?? '')=='nonaktif')?'selected':'' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brew flex-fill"><i class="fa-solid fa-save"></i> Simpan</button>
                        <a href="pengguna.php" class="btn btn-outline-secondary flex-fill">Reset</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-8 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-users"></i> Daftar Pengguna</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['nama']) ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><span class="badge bg-<?= $u['role']=='admin'?'dark':'primary' ?>"><?= ucfirst($u['role']) ?></span></td>
                                <td><span class="badge bg-<?= $u['status']=='aktif'?'success':'secondary' ?>"><?= ucfirst($u['status']) ?></span></td>
                                <td class="text-end">
                                    <a href="pengguna.php?edit=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="pengguna_hapus.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                                       onclick="return confirm('Hapus pengguna <?= htmlspecialchars($u['nama']) ?>?')"><i class="fa-solid fa-trash"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
