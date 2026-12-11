<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_role(['admin']);

$meja_list = $koneksi->query("SELECT * FROM meja WHERE status='Aktif' ORDER BY nomor_meja+0, nomor_meja")->fetchAll(PDO::FETCH_ASSOC);
$profil = $koneksi->query("SELECT * FROM profil_umkm LIMIT 1")->fetch(PDO::FETCH_ASSOC);

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua QR Meja</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px 12px; margin: 0; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; }
        .label { border: 2px dashed #999; padding: 15px; text-align: center; border-radius: 10px; page-break-inside: avoid; }
        .label img { max-width: 150px; width: 100%; height: auto; display: block; margin: 8px auto; aspect-ratio: 1/1; }
        h2 { margin: 8px 0 2px; }
        .no-print { margin-bottom: 20px; }
        @media print {
            .no-print { display: none; }
            .grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
            body { padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak Semua</button>
        <span style="color:#888">Total <?= count($meja_list) ?> meja aktif</span>
    </div>
    <div class="grid">
        <?php foreach ($meja_list as $m): ?>
        <?php
            $link_meja = $base_url . '/pesan.php?meja=' . urlencode($m['nomor_meja']);
            $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($link_meja);
        ?>
        <div class="label">
            <small><?= htmlspecialchars($profil['nama_umkm'] ?? 'Warung Om Brew') ?></small>
            <img src="<?= htmlspecialchars($qr_url) ?>" style="width:150px;height:150px;display:block;margin:8px auto">
            <h2>MEJA <?= htmlspecialchars($m['nomor_meja']) ?></h2>
            <small style="color:#888">Scan untuk pesan menu</small>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if (empty($meja_list)): ?>
        <p class="text-center">Belum ada meja aktif.</p>
    <?php endif; ?>
</body>
</html>
