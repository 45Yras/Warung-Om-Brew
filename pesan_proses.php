<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
// TIDAK ADA cek_login() - form ini diisi oleh pelanggan umum

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pesan.php");
    exit;
}

$nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
$meja           = trim($_POST['meja'] ?? '');
$meja           = $meja === '' ? null : $meja;
$metode         = $_POST['metode_pembayaran'] ?? 'Tunai';
$produk_ids     = explode(',', $_POST['produk_ids'] ?? '');
$qtys           = explode(',', $_POST['qtys'] ?? '');

if ($nama_pelanggan === '') {
    header("Location: pesan.php?msg=" . urlencode("Nama pemesan wajib diisi."));
    exit;
}
if (empty($produk_ids) || $produk_ids[0] === '') {
    header("Location: pesan.php?msg=" . urlencode("Keranjang masih kosong."));
    exit;
}

try {
    $koneksi->beginTransaction();

    $total = 0;
    $items = [];

    for ($i = 0; $i < count($produk_ids); $i++) {
        $id_produk = (int)$produk_ids[$i];
        $qty = (int)$qtys[$i];
        if ($qty <= 0) continue;

        $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id = ? AND status = 'Aktif'");
        $stmt->execute([$id_produk]);
        $produk = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produk) throw new Exception("Salah satu produk tidak ditemukan / tidak aktif.");
        if ($produk['stok'] < $qty) throw new Exception("Stok " . $produk['nama_produk'] . " tidak mencukupi saat ini.");

        $subtotal = $produk['harga'] * $qty;
        $total += $subtotal;

        $items[] = [
            'id_produk'   => $produk['id'],
            'nama_produk' => $produk['nama_produk'],
            'harga'       => $produk['harga'],
            'qty'         => $qty,
            'subtotal'    => $subtotal
        ];
    }

    if (empty($items)) throw new Exception("Tidak ada produk valid dalam keranjang.");

    $no_pesanan = buat_no_pesanan($koneksi);

    $stmt = $koneksi->prepare("INSERT INTO pesanan_online (no_pesanan, nama_pelanggan, meja, metode_pembayaran, total, status)
                                VALUES (?, ?, ?, ?, ?, 'Menunggu')");
    $stmt->execute([$no_pesanan, $nama_pelanggan, $meja, $metode, $total]);
    $id_pesanan = $koneksi->lastInsertId();

    $stmtDetail = $koneksi->prepare("INSERT INTO pesanan_online_detail (id_pesanan, id_produk, nama_produk, harga, qty, subtotal) VALUES (?,?,?,?,?,?)");
    foreach ($items as $it) {
        $stmtDetail->execute([$id_pesanan, $it['id_produk'], $it['nama_produk'], $it['harga'], $it['qty'], $it['subtotal']]);
    }

    $koneksi->commit();
    header("Location: pesan_selesai.php?id=" . $id_pesanan);
    exit;

} catch (Exception $e) {
    $koneksi->rollBack();
    header("Location: pesan.php?msg=" . urlencode("Gagal mengirim pesanan: " . $e->getMessage()));
    exit;
}
