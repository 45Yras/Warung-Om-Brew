<?php
require_once 'includes/fungsi.php';
require_once 'config/koneksi.php';
cek_login();

$dari   = $_GET['dari'] ?? date('Y-m-d');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$stmt = $koneksi->prepare("SELECT t.no_transaksi, t.tanggal, u.nama as kasir, t.subtotal, t.diskon, t.total, t.metode_pembayaran
                            FROM transaksi t JOIN users u ON u.id = t.id_user
                            WHERE DATE(t.tanggal) BETWEEN ? AND ? AND t.status='Selesai'
                            ORDER BY t.tanggal");
$stmt->execute([$dari, $sampai]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_om_brew_' . $dari . '_sd_' . $sampai . '.csv');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar

fputcsv($output, ['LAPORAN PENJUALAN WARUNG OM BREW']);
fputcsv($output, ['Periode', $dari . ' s/d ' . $sampai]);
fputcsv($output, []);
fputcsv($output, ['No Transaksi', 'Tanggal', 'Kasir', 'Subtotal', 'Diskon', 'Total', 'Metode Pembayaran']);

$grand_total = 0;
foreach ($data as $row) {
    fputcsv($output, [
        $row['no_transaksi'],
        date('d/m/Y H:i', strtotime($row['tanggal'])),
        $row['kasir'],
        $row['subtotal'],
        $row['diskon'],
        $row['total'],
        $row['metode_pembayaran']
    ]);
    $grand_total += $row['total'];
}

fputcsv($output, []);
fputcsv($output, ['', '', '', '', 'TOTAL', $grand_total, '']);

fclose($output);
exit;
