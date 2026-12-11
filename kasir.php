<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();
$judul = "Kasir / Transaksi";

$makanan = $koneksi->query("SELECT * FROM produk WHERE kategori='Makanan' AND status='Aktif' AND stok > 0 ORDER BY nama_produk")->fetchAll(PDO::FETCH_ASSOC);
$minuman = $koneksi->query("SELECT * FROM produk WHERE kategori='Minuman' AND status='Aktif' AND stok > 0 ORDER BY nama_produk")->fetchAll(PDO::FETCH_ASSOC);
$semua_produk = array_merge($makanan, $minuman);

$no_transaksi_preview = buat_no_transaksi($koneksi);

require 'includes/header.php';
?>
<?php require 'includes/sidebar.php'; ?>
<div class="main-content">
    <?php require 'includes/topbar.php'; ?>

    <div class="row g-3">
        <!-- Daftar Produk -->
        <div class="col-lg-7 col-12">
            <div class="card p-3">
                <h6 class="mb-3"><i class="fa-solid fa-utensils"></i> Pilih Produk</h6>
                <div class="mb-3">
                    <input type="text" id="cariProduk" class="form-control" placeholder="Cari nama makanan / minuman...">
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
        </div>

        <!-- Keranjang / Transaksi -->
        <div class="col-lg-5 col-12" id="areaTransaksi">
            <div class="card p-3 sticky-lg-top" style="top: 20px; z-index: 10;">
                <h6 class="mb-1"><i class="fa-solid fa-cash-register"></i> Transaksi Kasir</h6>
                <small class="text-muted d-block mb-3">
                    No: <b><?= $no_transaksi_preview ?></b> &nbsp;|&nbsp;
                    <?= date('d-m-Y') ?> &nbsp;|&nbsp;
                    Kasir: <b><?= htmlspecialchars($_SESSION['nama']) ?></b>
                </small>

                <form id="formTransaksi" action="kasir_proses.php" method="POST">
                    <div class="table-responsive mb-2" style="max-height:260px; overflow-y:auto;">
                        <table class="table table-sm align-middle mb-0" id="tabelKeranjang">
                            <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th style="width:85px" class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                            <tbody id="isiKeranjang">
                                <tr id="rowKosong"><td colspan="5" class="text-center text-muted py-3">Keranjang masih kosong</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between py-1"><span>Subtotal</span><b id="txtSubtotal">Rp 0</b></div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Diskon (Rp)</span>
                        <input type="number" name="diskon" id="inputDiskon" class="form-control form-control-sm text-end" style="width:120px" value="0" min="0">
                    </div>
                    <div class="d-flex justify-content-between fs-5 border-top pt-2 mb-3">
                        <span class="fw-bold">Total</span><b id="txtTotal" class="text-brew">Rp 0</b>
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

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Uang Dibayar</label>
                            <input type="number" name="uang_dibayar" id="inputBayar" class="form-control" min="0" required placeholder="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kembalian</label>
                            <input type="text" id="txtKembalian" class="form-control bg-light" value="Rp 0" readonly>
                        </div>
                    </div>

                    <input type="hidden" name="produk_ids" id="produk_ids">
                    <input type="hidden" name="qtys" id="qtys">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brew flex-fill py-2"><i class="fa-solid fa-money-bill"></i> BAYAR</button>
                        <button type="button" class="btn btn-outline-danger flex-fill py-2" onclick="batalTransaksi()"><i class="fa-solid fa-xmark"></i> BATAL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Floating Cart Button untuk Layar Mobile/Tablet -->
<a href="#areaTransaksi" class="btn btn-brew floating-cart-btn d-lg-none" id="btnFloatingCart">
    <i class="fa-solid fa-cart-shopping"></i>
    <span id="floatingCartCount">0</span> Item | <span id="floatingCartTotal">Rp 0</span>
</a>

<script>
let keranjang = {}; // id -> {nama, harga, qty, stok}

function renderKeranjang() {
    const tbody = document.getElementById('isiKeranjang');
    const ids = Object.keys(keranjang);
    let totalQty = 0;
    let subtotal = 0;

    if (ids.length === 0) {
        tbody.innerHTML = '<tr id="rowKosong"><td colspan="5" class="text-center text-muted py-3">Keranjang masih kosong</td></tr>';
    } else {
        tbody.innerHTML = '';
        ids.forEach(id => {
            const item = keranjang[id];
            const itemSubtotal = item.harga * item.qty;
            totalQty += item.qty;
            subtotal += itemSubtotal;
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
                <td class="text-end small fw-semibold">${formatRupiah(itemSubtotal)}</td>
                <td class="text-end"><button type="button" class="btn btn-sm text-danger p-0 ms-1" onclick="hapusItem(${id})"><i class="fa-solid fa-trash"></i></button></td>
            </tr>`;
        });
    }

    const floatBtn = document.getElementById('btnFloatingCart');
    const floatCount = document.getElementById('floatingCartCount');
    const floatTotal = document.getElementById('floatingCartTotal');
    if (floatBtn && floatCount && floatTotal) {
        if (totalQty > 0) {
            floatCount.innerText = totalQty;
            floatTotal.innerText = formatRupiah(subtotal);
            floatBtn.style.display = 'flex';
        } else {
            floatBtn.style.display = 'none';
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
    let subtotal = 0;
    Object.values(keranjang).forEach(i => subtotal += i.harga * i.qty);
    const diskon = parseFloat(document.getElementById('inputDiskon').value) || 0;
    const total = Math.max(subtotal - diskon, 0);
    document.getElementById('txtSubtotal').innerText = formatRupiah(subtotal);
    document.getElementById('txtTotal').innerText = formatRupiah(total);
    hitungKembalian();
}

function hitungKembalian() {
    const subtotal = Object.values(keranjang).reduce((a,i) => a + i.harga*i.qty, 0);
    const diskon = parseFloat(document.getElementById('inputDiskon').value) || 0;
    const total = Math.max(subtotal - diskon, 0);
    const bayar = parseFloat(document.getElementById('inputBayar').value) || 0;
    const kembali = bayar - total;
    document.getElementById('txtKembalian').value = formatRupiah(kembali < 0 ? 0 : kembali);
}

function formatRupiah(angka) {
    return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
}

function batalTransaksi() {
    if (confirm('Batalkan transaksi ini?')) {
        keranjang = {};
        renderKeranjang();
        document.getElementById('inputBayar').value = '';
        document.getElementById('inputDiskon').value = 0;
    }
}

document.getElementById('inputDiskon').addEventListener('input', hitungTotal);
document.getElementById('inputBayar').addEventListener('input', hitungKembalian);

document.getElementById('cariProduk').addEventListener('input', function() {
    const kata = this.value.toLowerCase();
    document.querySelectorAll('.col-produk').forEach(el => {
        const nama = el.querySelector('.nama').innerText.toLowerCase();
        el.style.display = nama.includes(kata) ? '' : 'none';
    });
});

document.getElementById('formTransaksi').addEventListener('submit', function(e) {
    const ids = Object.keys(keranjang);
    if (ids.length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong, silakan pilih produk terlebih dahulu.');
        return;
    }
    const bayar = parseFloat(document.getElementById('inputBayar').value) || 0;
    const subtotal = Object.values(keranjang).reduce((a,i) => a + i.harga*i.qty, 0);
    const diskon = parseFloat(document.getElementById('inputDiskon').value) || 0;
    const total = Math.max(subtotal - diskon, 0);
    if (bayar < total) {
        e.preventDefault();
        alert('Uang dibayar kurang dari total transaksi.');
        return;
    }
    document.getElementById('produk_ids').value = ids.join(',');
    document.getElementById('qtys').value = ids.map(id => keranjang[id].qty).join(',');
});
</script>

<?php require 'includes/footer.php'; ?>