<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: kasir.php");
    exit;
}

$produk_ids = explode(',', $_POST['produk_ids'] ?? '');
$qtys       = explode(',', $_POST['qtys'] ?? '');
$diskon     = (float)($_POST['diskon'] ?? 0);
$metode     = $_POST['metode_pembayaran'];
$uang_dibayar = (float)$_POST['uang_dibayar'];

if (empty($produk_ids) || $produk_ids[0] === '') {
    header("Location: kasir.php?msg=" . urlencode("Keranjang kosong."));
    exit;
}

try {
    $koneksi->beginTransaction();

    $subtotal_total = 0;
    $items = [];

    // Validasi produk & stok, hitung subtotal
    for ($i = 0; $i < count($produk_ids); $i++) {
        $id_produk = (int)$produk_ids[$i];
        $qty = (int)$qtys[$i];
        if ($qty <= 0) continue;

        $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id = ? FOR UPDATE");
        $stmt->execute([$id_produk]);
        $produk = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produk) throw new Exception("Produk tidak ditemukan.");
        if ($produk['stok'] < $qty) throw new Exception("Stok " . $produk['nama_produk'] . " tidak mencukupi.");

        $subtotal_item = $produk['harga'] * $qty;
        $subtotal_total += $subtotal_item;

        $items[] = [
            'id_produk'   => $produk['id'],
            'nama_produk' => $produk['nama_produk'],
            'harga'       => $produk['harga'],
            'qty'         => $qty,
            'subtotal'    => $subtotal_item
        ];
    }

    if (empty($items)) throw new Exception("Tidak ada produk valid dalam keranjang.");

    $total = max($subtotal_total - $diskon, 0);
    if ($uang_dibayar < $total) throw new Exception("Uang dibayar kurang dari total.");

    $kembalian = $uang_dibayar - $total;
    $no_transaksi = buat_no_transaksi($koneksi);

    // Simpan header transaksi
    $stmt = $koneksi->prepare("INSERT INTO transaksi
        (no_transaksi, tanggal, id_user, subtotal, diskon, total, metode_pembayaran, uang_dibayar, kembalian, status)
        VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, 'Selesai')");
    $stmt->execute([$no_transaksi, $_SESSION['user_id'], $subtotal_total, $diskon, $total, $metode, $uang_dibayar, $kembalian]);
    $id_transaksi = $koneksi->lastInsertId();

    // Simpan detail & kurangi stok otomatis
    $stmtDetail = $koneksi->prepare("INSERT INTO transaksi_detail (id_transaksi, id_produk, nama_produk, harga, qty, subtotal) VALUES (?,?,?,?,?,?)");
    $stmtStok   = $koneksi->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");

    foreach ($items as $it) {
        $stmtDetail->execute([$id_transaksi, $it['id_produk'], $it['nama_produk'], $it['harga'], $it['qty'], $it['subtotal']]);
        $stmtStok->execute([$it['qty'], $it['id_produk']]);
    }

    $koneksi->commit();
    header("Location: struk.php?id=" . $id_transaksi);
    exit;

} catch (Exception $e) {
    $koneksi->rollBack();
    header("Location: kasir.php?msg=" . urlencode("Transaksi gagal: " . $e->getMessage()));
    exit;
}
