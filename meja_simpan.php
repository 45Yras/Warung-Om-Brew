<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: meja.php");
    exit;
}

$id         = $_POST['id'] ?? null;
$nomor_meja = trim($_POST['nomor_meja']);
$keterangan = trim($_POST['keterangan']) ?: null;
$status     = $_POST['status'];

try {
    if ($id) {
        $stmt = $koneksi->prepare("UPDATE meja SET nomor_meja=?, keterangan=?, status=? WHERE id=?");
        $stmt->execute([$nomor_meja, $keterangan, $status, $id]);
        $pesan = "Meja berhasil diperbarui.";
    } else {
        $stmt = $koneksi->prepare("INSERT INTO meja (nomor_meja, keterangan, status) VALUES (?,?,?)");
        $stmt->execute([$nomor_meja, $keterangan, $status]);
        $pesan = "Meja berhasil ditambahkan.";
    }
    header("Location: meja.php?msg=" . urlencode($pesan));
} catch (PDOException $e) {
    header("Location: meja.php?msg=" . urlencode("Gagal menyimpan: nomor meja mungkin sudah dipakai."));
}
exit;
