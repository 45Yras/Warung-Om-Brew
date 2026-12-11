<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Profil UMKM";

$profil = $koneksi->query("SELECT * FROM profil_umkm LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$mode_edit = isset($_GET['edit']) && $_SESSION['role'] === 'admin';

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

    <div class="row justify-content-center">
        <div class="col-lg-8 col-12">
            <div class="card p-3 p-sm-4">
                <?php if ($mode_edit): ?>
                    <h6 class="mb-3"><i class="fa-solid fa-pen"></i> Edit Profil UMKM</h6>
                    <form action="profil_simpan.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $profil['id'] ?>">
                        <input type="hidden" name="logo_lama" value="<?= htmlspecialchars($profil['logo'] ?? '') ?>">
                        <div class="mb-2">
                            <label class="form-label">Nama UMKM</label>
                            <input type="text" name="nama_umkm" class="form-control" required value="<?= htmlspecialchars($profil['nama_umkm']) ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Pemilik</label>
                            <input type="text" name="nama_pemilik" class="form-control" required value="<?= htmlspecialchars($profil['nama_pemilik']) ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($profil['alamat']) ?></textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-12 col-md-6 mb-2">
                                <label class="form-label">No. WhatsApp</label>
                                <input type="text" name="no_whatsapp" class="form-control" value="<?= htmlspecialchars($profil['no_whatsapp']) ?>">
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profil['email']) ?>">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Jam Operasional</label>
                            <input type="text" name="jam_operasional" class="form-control" value="<?= htmlspecialchars($profil['jam_operasional']) ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Deskripsi Usaha</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($profil['deskripsi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Logo / Foto Warung</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-brew"><i class="fa-solid fa-save"></i> Simpan</button>
                            <a href="profil.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center mb-3">
                        <?php if (!empty($profil['logo'])): ?>
                            <img src="assets/img/profil/<?= htmlspecialchars($profil['logo']) ?>" class="rounded mb-2" style="max-width:120px;width:100%;height:auto">
                        <?php else: ?>
                            <i class="fa-solid fa-store fa-4x text-secondary mb-2"></i>
                        <?php endif; ?>
                        <h4 class="fw-bold"><?= htmlspecialchars($profil['nama_umkm']) ?></h4>
                    </div>
                    <div class="table-responsive">
                    <table class="table table-borderless align-top mb-0">
                        <tr><td style="width: 140px; min-width: 120px;" class="fw-semibold text-nowrap">Nama Pemilik</td><td>: <?= htmlspecialchars($profil['nama_pemilik']) ?></td></tr>
                        <tr><td class="fw-semibold text-nowrap">Alamat</td><td>: <?= nl2br(htmlspecialchars($profil['alamat'])) ?></td></tr>
                        <tr><td class="fw-semibold text-nowrap">No. WhatsApp</td><td>: <?= htmlspecialchars($profil['no_whatsapp']) ?></td></tr>
                        <tr><td class="fw-semibold text-nowrap">Email</td><td>: <?= htmlspecialchars($profil['email']) ?></td></tr>
                        <tr><td class="fw-semibold text-nowrap">Jam Operasional</td><td>: <?= htmlspecialchars($profil['jam_operasional']) ?></td></tr>
                    </table>
                    </div>
                    <p class="mt-2"><b>Deskripsi:</b><br><?= nl2br(htmlspecialchars($profil['deskripsi'])) ?></p>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="profil.php?edit=1" class="btn btn-brew"><i class="fa-solid fa-pen"></i> Edit Profil</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
