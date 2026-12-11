<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

$id = $_GET['id'] ?? 0;
$stmt = $koneksi->prepare("SELECT * FROM meja WHERE id = ?");
$stmt->execute([$id]);
$meja = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$meja) die("Meja tidak ditemukan.");

$profil = $koneksi->query("SELECT * FROM profil_umkm LIMIT 1")->fetch(PDO::FETCH_ASSOC);

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/');
$link_meja = $base_url . '/pesan.php?meja=' . urlencode($meja['nomor_meja']);
$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=' . urlencode($link_meja);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Meja <?= htmlspecialchars($meja['nomor_meja']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 25px 15px; margin: 0; }
        .label { border: 2px dashed #999; padding: 25px 15px; max-width: 320px; width: 100%; margin: auto; border-radius: 10px; box-sizing: border-box; }
        .label img { max-width: 220px; width: 100%; height: auto; display: block; margin: 15px auto; aspect-ratio: 1/1; }
        h2 { margin: 10px 0 2px; }
        .no-print { margin-top: 20px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="label">
        <b><?= htmlspecialchars($profil['nama_umkm'] ?? 'Warung Om Brew') ?></b>
        <img src="<?= htmlspecialchars($qr_url) ?>" style="width:220px;height:220px;display:block;margin:15px auto">
        <h2>MEJA <?= htmlspecialchars($meja['nomor_meja']) ?></h2>
        <p style="color:#888;margin:0">Scan untuk pesan menu</p>
    </div>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak</button>
    </div>
</body>
</html>
