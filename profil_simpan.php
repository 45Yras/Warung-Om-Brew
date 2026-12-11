<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profil.php");
    exit;
}

$id              = $_POST['id'];
$nama_umkm       = trim($_POST['nama_umkm']);
$nama_pemilik    = trim($_POST['nama_pemilik']);
$alamat          = trim($_POST['alamat']);
$no_whatsapp     = trim($_POST['no_whatsapp']);
$email           = trim($_POST['email']);
$jam_operasional = trim($_POST['jam_operasional']);
$deskripsi       = trim($_POST['deskripsi']);
$logo            = $_POST['logo_lama'] ?? null;

if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','webp'])) {
        $nama_file = 'logo_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['logo']['tmp_name'], 'assets/img/profil/' . $nama_file)) {
            $logo = $nama_file;
        }
    }
}

$stmt = $koneksi->prepare("UPDATE profil_umkm SET nama_umkm=?, nama_pemilik=?, alamat=?, no_whatsapp=?, email=?, jam_operasional=?, deskripsi=?, logo=? WHERE id=?");
$stmt->execute([$nama_umkm, $nama_pemilik, $alamat, $no_whatsapp, $email, $jam_operasional, $deskripsi, $logo, $id]);

header("Location: profil.php?msg=" . urlencode("Profil berhasil diperbarui."));
exit;
