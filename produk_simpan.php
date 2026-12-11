<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: produk.php");
    exit;
}

$id           = $_POST['id'] ?? null;
$kode_produk  = trim($_POST['kode_produk']);
$nama_produk  = trim($_POST['nama_produk']);
$kategori     = $_POST['kategori'];
$harga        = (float)$_POST['harga'];
$stok         = (int)$_POST['stok'];
$satuan       = trim($_POST['satuan']) ?: 'Porsi';
$status       = $_POST['status'];
$foto         = $_POST['foto_lama'] ?? null;

// Upload foto jika ada
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($ext, $allowed)) {
        $nama_file = 'produk_' . time() . '_' . rand(100,999) . '.' . $ext;
        $tujuan = 'assets/img/produk/' . $nama_file;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
            $foto = $nama_file;
        }
    }
}

try {
    if ($id) {
        // UPDATE
        $stmt = $koneksi->prepare("UPDATE produk SET kode_produk=?, nama_produk=?, kategori=?, harga=?, stok=?, satuan=?, foto=?, status=? WHERE id=?");
        $stmt->execute([$kode_produk, $nama_produk, $kategori, $harga, $stok, $satuan, $foto, $status, $id]);
        $pesan = "Produk berhasil diperbarui.";
    } else {
        // INSERT
        $stmt = $koneksi->prepare("INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok, satuan, foto, status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$kode_produk, $nama_produk, $kategori, $harga, $stok, $satuan, $foto, $status]);
        $pesan = "Produk berhasil ditambahkan.";
    }
    header("Location: produk.php?msg=" . urlencode($pesan));
} catch (PDOException $e) {
    header("Location: produk.php?msg=" . urlencode("Gagal menyimpan: kode produk mungkin sudah dipakai."));
}
exit;
