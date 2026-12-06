<?php
require 'includes/functions.php'; roles(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction(); $id = (int)$_POST['id'];
        $s = $pdo->prepare("SELECT * FROM borrowing WHERE id_borrow=? AND status='dipinjam' FOR UPDATE"); $s->execute([$id]); $br = $s->fetch();
        if (!$br) throw new Exception('Transaksi tidak aktif.');
        $d = $pdo->prepare("SELECT id_book,jumlah FROM detail_borrow WHERE id_borrow=?"); $d->execute([$id]);
        foreach ($d->fetchAll() as $x) $pdo->prepare("UPDATE books SET stok=stok+? WHERE id_book=?")->execute([$x['jumlah'], $x['id_book']]);
        $denda = hari_telat($br['tanggal_jatuh_tempo']) * DENDA_PER_HARI;
        $pdo->prepare("INSERT INTO returns(id_borrow,tanggal_kembali,total_denda) VALUES(?,CURDATE(),?)")->execute([$id, $denda]);
        $pdo->prepare("UPDATE borrowing SET status='dikembalikan' WHERE id_borrow=?")->execute([$id]);
        $pdo->commit(); flash('Pengembalian berhasil. Denda: ' . rupiah($denda), $denda ? 'info' : 'success');
    } catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); flash($ex->getMessage(), 'danger'); }
    header('Location: returns.php'); exit;
}
$rows = $pdo->query("SELECT br.id_borrow,br.tanggal_jatuh_tempo,m.nama,b.judul,d.jumlah FROM borrowing br JOIN members m ON m.id_member=br.id_member JOIN detail_borrow d ON d.id_borrow=br.id_borrow JOIN books b ON b.id_book=d.id_book WHERE br.status='dipinjam' ORDER BY br.tanggal_jatuh_tempo")->fetchAll();
$title = 'Pengembalian'; require 'includes/header.php';
?>
<div class="head"><div><h1>Pengembalian Buku</h1><p>Denda otomatis <?= rupiah(DENDA_PER_HARI) ?> per hari keterlambatan.</p></div></div>
<?php msg(); ?>
<div class="card"><div class="tablewrap"><table><thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh Tempo</th><th>Terlambat</th><th>Denda</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): $t = hari_telat($r['tanggal_jatuh_tempo']); ?>
<tr><td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?> <small>×<?= $r['jumlah'] ?></small></td><td><?= tgl($r['tanggal_jatuh_tempo']) ?></td>
<td><?= $t ? '<span class="badge b-bad">' . $t . ' hari</span>' : '<span class="badge b-ok">Tepat waktu</span>' ?></td><td class="money"><?= rupiah($t * DENDA_PER_HARI) ?></td>
<td><form method="post" onsubmit="return confirm('Konfirmasi pengembalian buku?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id_borrow'] ?>"><button class="btn btn-sm btn-ok">✔ Kembalikan</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6" class="empty">🎉 Tidak ada buku yang sedang dipinjam.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require 'includes/footer.php';
