<?php
require 'includes/functions.php'; roles(['admin', 'petugas']);
$rows = $pdo->query("SELECT br.id_borrow,m.nama,b.judul,br.tanggal_pinjam,br.tanggal_jatuh_tempo,br.status,r.tanggal_kembali,r.total_denda FROM borrowing br JOIN members m ON m.id_member=br.id_member JOIN detail_borrow d ON d.id_borrow=br.id_borrow JOIN books b ON b.id_book=d.id_book LEFT JOIN returns r ON r.id_borrow=br.id_borrow ORDER BY br.id_borrow DESC")->fetchAll();
if (isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename=laporan_perpustakaan.csv');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['ID', 'Anggota', 'Buku', 'Pinjam', 'Jatuh tempo', 'Status', 'Kembali', 'Denda']);
    foreach ($rows as $r) fputcsv($o, $r);
    exit;
}
$total = array_sum(array_column($rows, 'total_denda'));
$title = 'Laporan'; require 'includes/header.php';
?>
<div class="head"><div><h1>Laporan Perpustakaan</h1><p><?= count($rows) ?> transaksi · Total denda <?= rupiah($total) ?></p></div>
<div class="actions noprint"><a class="btn btn-ok" href="?csv=1">⬇ Export CSV</a><button class="btn btn-ghost" onclick="print()">🖨 Cetak</button></div></div>
<div class="card"><div class="tablewrap"><table><thead><tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Tempo</th><th>Status</th><th>Kembali</th><th>Denda</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td>#<?= $r['id_borrow'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?></td><td><?= tgl($r['tanggal_pinjam']) ?></td><td><?= tgl($r['tanggal_jatuh_tempo']) ?></td>
<td><span class="badge <?= $r['status'] === 'dikembalikan' ? 'b-ok' : 'b-warn' ?>"><?= e($r['status']) ?></span></td><td><?= tgl($r['tanggal_kembali']) ?></td><td class="money"><?= $r['total_denda'] !== null ? rupiah($r['total_denda']) : '-' ?></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php';
