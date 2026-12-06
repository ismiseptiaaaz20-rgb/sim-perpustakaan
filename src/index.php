<?php
require 'includes/functions.php'; login_required();
$u = $_SESSION['user']; $staff = in_array($u['role'], ['admin', 'petugas']);
if ($staff) {
    $stats = [
        ['📚', 'c1', 'Judul Buku', scalar("SELECT COUNT(*) FROM books")],
        ['👥', 'c2', 'Anggota', scalar("SELECT COUNT(*) FROM members")],
        ['📤', 'c3', 'Sedang Dipinjam', scalar("SELECT COUNT(*) FROM borrowing WHERE status='dipinjam'")],
        ['⏰', 'c4', 'Terlambat', scalar("SELECT COUNT(*) FROM borrowing WHERE status='dipinjam' AND tanggal_jatuh_tempo<CURDATE()")],
        ['💰', 'c5', 'Total Denda', rupiah(scalar("SELECT COALESCE(SUM(total_denda),0) FROM returns"))],
    ];
    $rows = $pdo->query("SELECT br.*,m.nama,b.judul FROM borrowing br JOIN members m ON m.id_member=br.id_member JOIN detail_borrow d ON d.id_borrow=br.id_borrow JOIN books b ON b.id_book=d.id_book ORDER BY br.id_borrow DESC LIMIT 6")->fetchAll();
} else {
    $mid = scalar("SELECT id_member FROM members WHERE id_user=?", [$u['id_user']]);
    $s = $pdo->prepare("SELECT br.*,b.judul FROM borrowing br JOIN detail_borrow d ON d.id_borrow=br.id_borrow JOIN books b ON b.id_book=d.id_book WHERE br.id_member=? ORDER BY br.id_borrow DESC");
    $s->execute([$mid ?: 0]); $rows = $s->fetchAll();
    $aktif = array_filter($rows, fn($r) => $r['status'] === 'dipinjam');
    $stats = [['📖', 'c1', 'Koleksi Buku', scalar("SELECT COUNT(*) FROM books")], ['📤', 'c3', 'Pinjaman Aktif', count($aktif)],
              ['⏰', 'c4', 'Terlambat', count(array_filter($aktif, fn($r) => $r['tanggal_jatuh_tempo'] < date('Y-m-d')))]];
}
$title = 'Dashboard'; require 'includes/header.php';
?>
<div class="head"><div><h1>Halo, <?= e($u['nama']) ?> 👋</h1><p><?= $staff ? 'Ringkasan aktivitas perpustakaan hari ini.' : 'Berikut ringkasan pinjamanmu.' ?></p></div>
<a class="btn" href="catalog.php">📖 Jelajahi Katalog</a></div>
<?php msg(); ?>
<div class="grid stats"><?php foreach ($stats as [$ik, $cl, $lb, $v]): ?>
  <div class="card stat"><i class="<?= $cl ?>"><?= $ik ?></i><div><b><?= e($v) ?></b><span><?= e($lb) ?></span></div></div>
<?php endforeach; ?></div>
<div class="card"><h3><?= $staff ? 'Transaksi Terbaru' : 'Riwayat Pinjaman' ?></h3>
<div class="tablewrap"><table><thead><tr><?= $staff ? '<th>Anggota</th>' : '' ?><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $r): $tel = $r['status'] === 'dipinjam' && $r['tanggal_jatuh_tempo'] < date('Y-m-d'); ?>
<tr><?= $staff ? '<td>' . e($r['nama']) . '</td>' : '' ?><td><?= e($r['judul']) ?></td><td><?= tgl($r['tanggal_pinjam']) ?></td><td class="<?= $tel ? 'late' : '' ?>"><?= tgl($r['tanggal_jatuh_tempo']) ?></td>
<td><span class="badge <?= $r['status'] === 'dikembalikan' ? 'b-ok' : ($tel ? 'b-bad' : 'b-warn') ?>"><?= $tel ? 'Terlambat' : ucfirst($r['status']) ?></span></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require 'includes/footer.php';
