<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pengguna.php");
    exit;
}

$id       = $_POST['id'] ?? null;
$nama     = trim($_POST['nama']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$role     = $_POST['role'];
$status   = $_POST['status'];

try {
    if ($id) {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $koneksi->prepare("UPDATE users SET nama=?, username=?, password=?, role=?, status=? WHERE id=?");
            $stmt->execute([$nama, $username, $hash, $role, $status, $id]);
        } else {
            $stmt = $koneksi->prepare("UPDATE users SET nama=?, username=?, role=?, status=? WHERE id=?");
            $stmt->execute([$nama, $username, $role, $status, $id]);
        }
        $pesan = "Pengguna berhasil diperbarui.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $koneksi->prepare("INSERT INTO users (nama, username, password, role, status) VALUES (?,?,?,?,?)");
        $stmt->execute([$nama, $username, $hash, $role, $status]);
        $pesan = "Pengguna berhasil ditambahkan.";
    }
    header("Location: pengguna.php?msg=" . urlencode($pesan));
} catch (PDOException $e) {
    header("Location: pengguna.php?msg=" . urlencode("Gagal: username mungkin sudah digunakan."));
}
exit;
