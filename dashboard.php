<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Dashboard";

// Statistik hari ini
$stmt = $koneksi->query("SELECT COALESCE(SUM(total),0) as total_penjualan, COUNT(*) as jml_transaksi
                          FROM transaksi WHERE DATE(tanggal) = CURDATE() AND status='Selesai'");
$today = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $koneksi->query("SELECT COALESCE(SUM(td.qty),0) as jml
                          FROM transaksi_detail td
                          JOIN transaksi t ON t.id = td.id_transaksi
                          WHERE DATE(t.tanggal) = CURDATE() AND t.status='Selesai'");
$produk_terjual_hari_ini = $stmt->fetch(PDO::FETCH_ASSOC)['jml'];

$stmt = $koneksi->query("SELECT COALESCE(SUM(total),0) as total
                          FROM transaksi
                          WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE()) AND status='Selesai'");
$pendapatan_bulan_ini = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Transaksi terbaru
$stmt = $koneksi->query("SELECT t.*, u.nama as nama_kasir FROM transaksi t
                          JOIN users u ON u.id = t.id_user
                          ORDER BY t.tanggal DESC LIMIT 5");
$transaksi_terbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Produk untuk ditampilkan (menu makanan & minuman)
$makanan = $koneksi->query("SELECT * FROM produk WHERE kategori='Makanan' AND status='Aktif' ORDER BY nama_produk")->fetchAll(PDO::FETCH_ASSOC);
$minuman = $koneksi->query("SELECT * FROM produk WHERE kategori='Minuman' AND status='Aktif' ORDER BY nama_produk")->fetchAll(PDO::FETCH_ASSOC);

$jml_pesanan_menunggu = $koneksi->query("SELECT COUNT(*) FROM pesanan_online WHERE status='Menunggu'")->fetchColumn();

require 'includes/header.php';
?>
<?php require 'includes/sidebar.php'; ?>
<div class="main-content">
    <?php require 'includes/topbar.php'; ?>

    <div id="bannerPesananMenunggu" class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2" style="<?= $jml_pesanan_menunggu > 0 ? '' : 'display:none' ?>">
        <span><i class="fa-solid fa-bell-concierge"></i> Ada <b id="jumlahPesananBanner"><?= $jml_pesanan_menunggu ?></b> pesanan online yang menunggu konfirmasi.</span>
        <a href="pesanan_masuk.php" class="btn btn-sm btn-brew">Lihat Pesanan</a>
    </div>

    <div class="card p-3 mb-3 d-flex flex-row justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <b><i class="fa-solid fa-qrcode"></i> Link Pesan Online untuk Pelanggan</b><br>
            <small class="text-muted">Bagikan link ini atau buat QR code dari link ini untuk ditaruh di meja pelanggan.</small>
        </div>
        <code id="linkPesan" class="bg-light p-2 rounded" style="word-break:break-all;max-width:100%"></code>
        <button class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('linkPesan').innerText); alert('Link disalin!')">
            <i class="fa-solid fa-copy"></i> Salin Link
        </button>
    </div>
    <script>
        document.getElementById('linkPesan').innerText = window.location.origin + window.location.pathname.replace('dashboard.php','pesan.php');
    </script>

    <div class="row g-2 g-sm-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card card-stat bg-brew-1 p-2 p-sm-3 d-flex flex-row align-items-center gap-2 gap-sm-3">
                <div class="icon-box"><i class="fa-solid fa-sack-dollar"></i></div>
                <div class="text-truncate">
                    <small class="d-block text-truncate">Penjualan Hari Ini</small>
                    <h5 class="mb-0 text-truncate"><?= rupiah($today['total_penjualan']) ?></h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-stat bg-brew-2 p-2 p-sm-3 d-flex flex-row align-items-center gap-2 gap-sm-3">
                <div class="icon-box"><i class="fa-solid fa-receipt"></i></div>
                <div>
                    <small class="d-block text-truncate">Jumlah Transaksi</small>
                    <h5 class="mb-0"><?= (int)$today['jml_transaksi'] ?></h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-stat bg-brew-3 p-2 p-sm-3 d-flex flex-row align-items-center gap-2 gap-sm-3">
                <div class="icon-box"><i class="fa-solid fa-bowl-food"></i></div>
                <div>
                    <small class="d-block text-truncate">Produk Terjual</small>
                    <h5 class="mb-0"><?= (int)$produk_terjual_hari_ini ?></h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-stat bg-brew-4 p-2 p-sm-3 d-flex flex-row align-items-center gap-2 gap-sm-3">
                <div class="icon-box"><i class="fa-solid fa-chart-simple"></i></div>
                <div class="text-truncate">
                    <small class="d-block text-truncate">Pendapatan Bulan Ini</small>
                    <h5 class="mb-0 text-truncate"><?= rupiah($pendapatan_bulan_ini) ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-utensils"></i> Menu Produk</h6>
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#makanan">Makanan</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#minuman">Minuman</button></li>
                </ul>
                <div class="tab-content pt-3">
                    <div class="tab-pane fade show active" id="makanan">
                        <div class="grid-produk">
                            <?php foreach ($makanan as $p): ?>
                            <div class="produk-item">
                                <?php if (!empty($p['foto']) && file_exists('assets/img/produk/' . $p['foto'])): ?>
                                    <img src="assets/img/produk/<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                                <?php else: ?>
                                    <div class="img-placeholder">
                                        <i class="fa-solid fa-image fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="nama"><?= htmlspecialchars($p['nama_produk']) ?></div>
                                    <div class="harga"><?= rupiah($p['harga']) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="minuman">
                        <div class="grid-produk">
                            <?php foreach ($minuman as $p): ?>
                            <div class="produk-item">
                                <?php if (!empty($p['foto']) && file_exists('assets/img/produk/' . $p['foto'])): ?>
                                    <img src="assets/img/produk/<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                                <?php else: ?>
                                    <div class="img-placeholder">
                                        <i class="fa-solid fa-image fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="nama"><?= htmlspecialchars($p['nama_produk']) ?></div>
                                    <div class="harga"><?= rupiah($p['harga']) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-clock"></i> Transaksi Terbaru</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>No</th><th>Kasir</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        <?php if (empty($transaksi_terbaru)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada transaksi</td></tr>
                        <?php endif; ?>
                        <?php foreach ($transaksi_terbaru as $t): ?>
                            <tr>
                                <td><small class="fw-bold"><?= htmlspecialchars($t['no_transaksi']) ?></small></td>
                                <td><?= htmlspecialchars($t['nama_kasir']) ?></td>
                                <td class="text-end fw-semibold"><?= rupiah($t['total']) ?></td>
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