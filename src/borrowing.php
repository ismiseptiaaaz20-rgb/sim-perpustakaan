<?php
require 'includes/functions.php'; roles(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $idb = (int)$_POST['book']; $qty = max(1, (int)$_POST['qty']);
        if ($_POST['due'] < date('Y-m-d')) throw new Exception('Tanggal jatuh tempo tidak boleh sebelum hari ini.');
        $s = $pdo->prepare("SELECT stok FROM books WHERE id_book=? FOR UPDATE"); $s->execute([$idb]); $b = $s->fetch();
        if (!$b || $b['stok'] < $qty) throw new Exception('Stok buku tidak cukup.');
        $pdo->prepare("INSERT INTO borrowing(id_member,id_user,tanggal_pinjam,tanggal_jatuh_tempo) VALUES(?,?,CURDATE(),?)")->execute([(int)$_POST['member'], $_SESSION['user']['id_user'], $_POST['due']]);
        $bid = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO detail_borrow(id_borrow,id_book,jumlah) VALUES(?,?,?)")->execute([$bid, $idb, $qty]);
        $pdo->prepare("UPDATE books SET stok=stok-? WHERE id_book=?")->execute([$qty, $idb]);
        $pdo->commit(); flash('Peminjaman berhasil dicatat.');
    } catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); flash($ex->getMessage(), 'danger'); }
    header('Location: borrowing.php'); exit;
}
$members = $pdo->query("SELECT * FROM members WHERE status='aktif' ORDER BY nama")->fetchAll();
$books = $pdo->query("SELECT * FROM books WHERE stok>0 ORDER BY judul")->fetchAll();
$rows = $pdo->query("SELECT br.*,m.nama,b.judul,d.jumlah FROM borrowing br JOIN members m ON m.id_member=br.id_member JOIN detail_borrow d ON d.id_borrow=br.id_borrow JOIN books b ON b.id_book=d.id_book ORDER BY br.id_borrow DESC")->fetchAll();
$title = 'Peminjaman'; require 'includes/header.php';
?>
<div class="head"><div><h1>Peminjaman Buku</h1><p>Catat peminjaman baru. Stok berkurang otomatis.</p></div></div>
<?php msg(); ?>
<div class="card"><h3>📤 Peminjaman Baru</h3><form method="post" class="form"><?= csrf_field() ?>
<div class="s4"><label>Anggota</label><select name="member" required><option value="">— Pilih anggota —</option><?php foreach ($members as $m): ?><option value="<?= $m['id_member'] ?>"><?= e($m['nomor_anggota'] . ' - ' . $m['nama']) ?></option><?php endforeach; ?></select></div>
<div class="s4"><label>Buku</label><select name="book" required><option value="">— Pilih buku —</option><?php foreach ($books as $b): ?><option value="<?= $b['id_book'] ?>"><?= e($b['judul'] . ' (stok ' . $b['stok'] . ')') ?></option><?php endforeach; ?></select></div>
<div class="s2"><label>Jumlah</label><input type="number" name="qty" min="1" value="1"></div>
<div class="s2"><label>Jatuh tempo</label><input type="date" name="due" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+7 days')) ?>"></div>
<div><button class="btn">💾 Simpan Peminjaman</button></div></form></div>
<div class="card"><h3>Riwayat Peminjaman</h3><div class="tablewrap"><table>
<thead><tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Qty</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $r): $tel = $r['status'] === 'dipinjam' && $r['tanggal_jatuh_tempo'] < date('Y-m-d'); ?>
<tr><td>#<?= $r['id_borrow'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?></td><td><?= $r['jumlah'] ?></td><td><?= tgl($r['tanggal_pinjam']) ?></td><td class="<?= $tel ? 'late' : '' ?>"><?= tgl($r['tanggal_jatuh_tempo']) ?></td>
<td><span class="badge <?= $r['status'] === 'dikembalikan' ? 'b-ok' : ($tel ? 'b-bad' : 'b-warn') ?>"><?= $tel ? 'Terlambat' : ucfirst($r['status']) ?></span></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php';
