<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
// TIDAK ADA cek_login() DI SINI - halaman ini memang untuk umum/pelanggan

$judul = "Pesan Menu";

$meja = isset($_GET['meja']) ? trim($_GET['meja']) : '';

$makanan = $koneksi->query("SELECT * FROM produk WHERE kategori='Makanan' AND status='Aktif' AND stok > 0 ORDER BY nama_produk")->fetchAll(PDO::FETCH_ASSOC);
$minuman = $koneksi->query("SELECT * FROM produk WHERE kategori='Minuman' AND status='Aktif' AND stok > 0 ORDER BY nama_produk")->fetchAll(PDO::FETCH_ASSOC);

$profil = $koneksi->query("SELECT * FROM profil_umkm LIMIT 1")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Menu - <?= htmlspecialchars($profil['nama_umkm'] ?? 'Warung Om Brew') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
</head>
<body style="background:#f5f2ee; padding-bottom: 70px;">

<div class="container py-3 py-sm-4" style="max-width:760px">
    <div class="text-center mb-3">
        <?php if (!empty($profil['logo']) && file_exists('assets/img/profil/' . $profil['logo'])): ?>
            <img src="assets/img/profil/<?= htmlspecialchars($profil['logo']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:50%;border:2px solid var(--brew-orange)">
        <?php else: ?>
            <i class="fa-solid fa-mug-hot fa-3x" style="color:var(--brew-brown)"></i>
        <?php endif; ?>
        <h4 class="mt-2 mb-0 fw-bold"><?= htmlspecialchars($profil['nama_umkm'] ?? 'Warung Om Brew') ?></h4>
        <small class="text-muted">Silakan pilih menu, lalu isi data pemesanan di bawah</small>
    </div>

    <div class="alert <?= $meja !== '' ? 'alert-success' : 'alert-secondary' ?> text-center py-2 mb-3 shadow-sm">
        <?php if ($meja !== ''): ?>
            <i class="fa-solid fa-chair text-success"></i> Pesanan untuk: <b>Meja <?= htmlspecialchars($meja) ?></b>
        <?php else: ?>
            <i class="fa-solid fa-bag-shopping text-secondary"></i> Pesanan: <b>Bawa Pulang / Takeaway</b>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-danger shadow-sm"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card p-3 mb-3">
        <h6 class="mb-3"><i class="fa-solid fa-utensils"></i> Pilih Menu</h6>
        <div class="mb-3">
            <input type="text" id="cariProduk" class="form-control" placeholder="Cari nama menu...">
        </div>
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabMakanan">Makanan</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabMinuman">Minuman</button></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="tabMakanan">
                <div class="grid-produk">
                    <?php foreach ($makanan as $p): ?>
                    <div class="col-produk">
                        <div class="produk-item" onclick="tambahKeKeranjang(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['nama_produk'])) ?>', <?= $p['harga'] ?>, <?= $p['stok'] ?>)">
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
                                <small class="text-muted d-block mt-1">Stok: <?= $p['stok'] ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="tab-pane fade" id="tabMinuman">
                <div class="grid-produk">
                    <?php foreach ($minuman as $p): ?>
                    <div class="col-produk">
                        <div class="produk-item" onclick="tambahKeKeranjang(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['nama_produk'])) ?>', <?= $p['harga'] ?>, <?= $p['stok'] ?>)">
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
                                <small class="text-muted d-block mt-1">Stok: <?= $p['stok'] ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3 shadow-sm" id="formPesanCard">
        <h6 class="mb-3"><i class="fa-solid fa-cart-shopping"></i> Keranjang Pesanan</h6>
        <form id="formPesan" action="pesan_proses.php" method="POST">
            <div class="table-responsive mb-2" style="max-height:240px;overflow-y:auto">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th style="width:85px" class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                    <tbody id="isiKeranjang">
                        <tr id="rowKosong"><td colspan="5" class="text-center text-muted py-3">Keranjang masih kosong, silakan pilih menu di atas</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between fs-5 border-top pt-2 mb-3">
                <span class="fw-bold">Total Pembayaran</span><b id="txtTotal" style="color:var(--brew-orange)">Rp 0</b>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pemesan</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Budi, Ani" required>
            </div>

            <label class="form-label fw-semibold">Metode Pembayaran</label>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach (['Tunai','QRIS','Transfer','E-Wallet'] as $i => $m): ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode<?= $i ?>" value="<?= $m ?>" <?= $i==0?'checked':'' ?>>
                    <label class="form-check-label" for="metode<?= $i ?>"><?= $m ?></label>
                </div>
                <?php endforeach; ?>
            </div>

            <input type="hidden" name="meja" value="<?= htmlspecialchars($meja) ?>">
            <input type="hidden" name="produk_ids" id="produk_ids">
            <input type="hidden" name="qtys" id="qtys">

            <button type="submit" class="btn btn-brew w-100 py-2 fs-6 fw-bold shadow-sm">
                <i class="fa-solid fa-paper-plane me-1"></i> Kirim Pesanan
            </button>
            <small class="text-muted d-block text-center mt-2">Pesanan akan langsung diterima kasir untuk diproses.</small>
        </form>
    </div>
</div>

<!-- Floating bottom order summary for customer phones -->
<div id="floatingBarPesan" class="floating-order-bar" style="display:none;">
    <div>
        <small class="d-block opacity-75"><span id="floatingPesanQty">0</span> menu dipilih</small>
        <strong id="floatingPesanTotal" class="fs-6">Rp 0</strong>
    </div>
    <a href="#formPesanCard" class="btn btn-sm btn-light fw-bold px-3 py-2 text-dark shadow-sm">
        <i class="fa-solid fa-cart-shopping me-1"></i> Keranjang
    </a>
</div>

<script>
let keranjang = {};

function renderKeranjang() {
    const tbody = document.getElementById('isiKeranjang');
    const ids = Object.keys(keranjang);
    let totalQty = 0;
    let totalSubtotal = 0;

    if (ids.length === 0) {
        tbody.innerHTML = '<tr id="rowKosong"><td colspan="5" class="text-center text-muted py-3">Keranjang masih kosong, silakan pilih menu di atas</td></tr>';
    } else {
        tbody.innerHTML = '';
        ids.forEach(id => {
            const item = keranjang[id];
            const subtotal = item.harga * item.qty;
            totalQty += item.qty;
            totalSubtotal += subtotal;
            tbody.innerHTML += `<tr>
                <td class="text-truncate" style="max-width:110px;">${item.nama}</td>
                <td class="small">${formatRupiah(item.harga)}</td>
                <td>
                    <div class="input-group input-group-sm">
                        <button type="button" class="btn btn-outline-secondary px-2" onclick="ubahQty(${id}, -1)">-</button>
                        <input type="text" class="form-control text-center px-1" value="${item.qty}" readonly>
                        <button type="button" class="btn btn-outline-secondary px-2" onclick="ubahQty(${id}, 1)">+</button>
                    </div>
                </td>
                <td class="text-end small fw-semibold">${formatRupiah(subtotal)}</td>
                <td class="text-end"><button type="button" class="btn btn-sm text-danger p-0 ms-1" onclick="hapusItem(${id})"><i class="fa-solid fa-trash"></i></button></td>
            </tr>`;
        });
    }

    const floatBar = document.getElementById('floatingBarPesan');
    const floatQty = document.getElementById('floatingPesanQty');
    const floatTotal = document.getElementById('floatingPesanTotal');
    if (floatBar && floatQty && floatTotal) {
        if (totalQty > 0) {
            floatQty.innerText = totalQty;
            floatTotal.innerText = formatRupiah(totalSubtotal);
            floatBar.style.display = 'flex';
        } else {
            floatBar.style.display = 'none';
        }
    }

    hitungTotal();
}

function tambahKeKeranjang(id, nama, harga, stok) {
    if (keranjang[id]) {
        if (keranjang[id].qty < stok) keranjang[id].qty++;
        else alert('Stok tidak mencukupi!');
    } else {
        keranjang[id] = { nama, harga, qty: 1, stok };
    }
    renderKeranjang();
}

function ubahQty(id, delta) {
    if (!keranjang[id]) return;
    const baru = keranjang[id].qty + delta;
    if (baru <= 0) { hapusItem(id); return; }
    if (baru > keranjang[id].stok) { alert('Stok tidak mencukupi!'); return; }
    keranjang[id].qty = baru;
    renderKeranjang();
}

function hapusItem(id) {
    delete keranjang[id];
    renderKeranjang();
}

function hitungTotal() {
    let total = 0;
    Object.values(keranjang).forEach(i => total += i.harga * i.qty);
    document.getElementById('txtTotal').innerText = formatRupiah(total);
}

function formatRupiah(angka) {
    return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
}

document.getElementById('cariProduk').addEventListener('input', function() {
    const kata = this.value.toLowerCase();
    document.querySelectorAll('.col-produk').forEach(el => {
        const nama = el.querySelector('.nama').innerText.toLowerCase();
        el.style.display = nama.includes(kata) ? '' : 'none';
    });
});

document.getElementById('formPesan').addEventListener('submit', function(e) {
    const ids = Object.keys(keranjang);
    if (ids.length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong, silakan pilih menu terlebih dahulu.');
        return;
    }
    document.getElementById('produk_ids').value = ids.join(',');
    document.getElementById('qtys').value = ids.map(id => keranjang[id].qty).join(',');
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
