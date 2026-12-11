<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

$id = $_GET['id'] ?? 0;

try {
    $koneksi->beginTransaction();

    $stmt = $koneksi->prepare("SELECT * FROM pesanan_online WHERE id = ? FOR UPDATE");
    $stmt->execute([$id]);
    $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pesanan) throw new Exception("Pesanan tidak ditemukan.");
    if ($pesanan['status'] !== 'Menunggu') throw new Exception("Pesanan ini sudah diproses sebelumnya.");

    $stmt = $koneksi->prepare("SELECT * FROM pesanan_online_detail WHERE id_pesanan = ?");
    $stmt->execute([$id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($items)) throw new Exception("Detail pesanan kosong.");

    // Cek & kunci stok tiap produk
    foreach ($items as $it) {
        $stmtP = $koneksi->prepare("SELECT * FROM produk WHERE id = ? FOR UPDATE");
        $stmtP->execute([$it['id_produk']]);
        $produk = $stmtP->fetch(PDO::FETCH_ASSOC);
        if (!$produk) throw new Exception("Produk " . $it['nama_produk'] . " tidak ditemukan.");
        if ($produk['stok'] < $it['qty']) throw new Exception("Stok " . $it['nama_produk'] . " tidak mencukupi (tersisa " . $produk['stok'] . ").");
    }

    // Buat transaksi resmi
    $no_transaksi = buat_no_transaksi($koneksi);
    $stmt = $koneksi->prepare("INSERT INTO transaksi
        (no_transaksi, tanggal, id_user, subtotal, diskon, total, metode_pembayaran, uang_dibayar, kembalian, status)
        VALUES (?, NOW(), ?, ?, 0, ?, ?, ?, 0, 'Selesai')");
    $stmt->execute([
        $no_transaksi, $_SESSION['user_id'], $pesanan['total'], $pesanan['total'],
        $pesanan['metode_pembayaran'], $pesanan['total']
    ]);
    $id_transaksi = $koneksi->lastInsertId();

    $stmtDetail = $koneksi->prepare("INSERT INTO transaksi_detail (id_transaksi, id_produk, nama_produk, harga, qty, subtotal) VALUES (?,?,?,?,?,?)");
    $stmtStok    = $koneksi->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");

    foreach ($items as $it) {
        $stmtDetail->execute([$id_transaksi, $it['id_produk'], $it['nama_produk'], $it['harga'], $it['qty'], $it['subtotal']]);
        $stmtStok->execute([$it['qty'], $it['id_produk']]);
    }

    // Update status pesanan online
    $stmt = $koneksi->prepare("UPDATE pesanan_online SET status = 'Dikonfirmasi', id_transaksi = ? WHERE id = ?");
    $stmt->execute([$id_transaksi, $id]);

    $koneksi->commit();
    header("Location: pesanan_masuk.php?msg=" . urlencode("Pesanan " . $pesanan['no_pesanan'] . " berhasil dikonfirmasi menjadi transaksi " . $no_transaksi . "."));
    exit;

} catch (Exception $e) {
    $koneksi->rollBack();
    header("Location: pesanan_masuk.php?msg=" . urlencode("Gagal konfirmasi: " . $e->getMessage()));
    exit;
}
