<?php
require 'includes/functions.php'; roles(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        try { $pdo->prepare("DELETE FROM books WHERE id_book=?")->execute([(int)$_POST['hapus']]); flash('Buku dihapus.'); }
        catch (Throwable $ex) { flash('Buku memiliki riwayat transaksi, tidak dapat dihapus.', 'danger'); }
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $v = [$_POST['cat'] ?: null, trim($_POST['judul']), trim($_POST['penulis']), trim($_POST['penerbit']), $_POST['tahun'] ?: null, trim($_POST['isbn']), trim($_POST['rak']), max(0, (int)$_POST['stok']), trim($_POST['desk'])];
        if ($id) { $v[] = $id; $pdo->prepare("UPDATE books SET id_category=?,judul=?,penulis=?,penerbit=?,tahun_terbit=?,isbn=?,rak=?,stok=?,deskripsi=? WHERE id_book=?")->execute($v); }
        else $pdo->prepare("INSERT INTO books(id_category,judul,penulis,penerbit,tahun_terbit,isbn,rak,stok,deskripsi) VALUES(?,?,?,?,?,?,?,?,?)")->execute($v);
        flash('Data buku disimpan.');
    }
    header('Location: books.php'); exit;
}
$cats = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();
$rows = $pdo->query("SELECT b.*,c.nama_kategori FROM books b LEFT JOIN categories c ON c.id_category=b.id_category ORDER BY b.id_book DESC")->fetchAll();
$edit = null;
if (isset($_GET['edit'])) { $s = $pdo->prepare("SELECT * FROM books WHERE id_book=?"); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch(); }
$title = 'Data Buku'; require 'includes/header.php';
?>
<div class="head"><div><h1>Manajemen Buku</h1><p>Tambah, ubah, dan hapus koleksi buku.</p></div></div>
<?php msg(); ?>
<div class="card"><h3><?= $edit ? '✏️ Edit Buku' : '➕ Tambah Buku' ?></h3>
<form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit['id_book'] ?? '') ?>">
<div class="s6"><label>Judul</label><input name="judul" value="<?= e($edit['judul'] ?? '') ?>" required></div>
<div class="s6"><label>Penulis</label><input name="penulis" value="<?= e($edit['penulis'] ?? '') ?>" required></div>
<div class="s3"><label>Kategori</label><select name="cat"><option value="">— Pilih —</option><?php foreach ($cats as $c): ?><option value="<?= $c['id_category'] ?>" <?= ($edit['id_category'] ?? '') == $c['id_category'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select></div>
<div class="s3"><label>Penerbit</label><input name="penerbit" value="<?= e($edit['penerbit'] ?? '') ?>"></div>
<div class="s2"><label>Tahun</label><input type="number" name="tahun" min="1901" max="2155" value="<?= e($edit['tahun_terbit'] ?? '') ?>"></div>
<div class="s2"><label>ISBN</label><input name="isbn" value="<?= e($edit['isbn'] ?? '') ?>"></div>
<div class="s1" style="grid-column:span 1"><label>Rak</label><input name="rak" value="<?= e($edit['rak'] ?? '') ?>"></div>
<div class="s1" style="grid-column:span 1"><label>Stok</label><input type="number" min="0" name="stok" value="<?= e($edit['stok'] ?? 0) ?>" required></div>
<div><label>Deskripsi</label><textarea name="desk"><?= e($edit['deskripsi'] ?? '') ?></textarea></div>
<div class="actions"><button class="btn">💾 Simpan Buku</button><?php if ($edit): ?><a href="books.php" class="btn btn-ghost">Batal</a><?php endif; ?></div>
</form></div>
<div class="card"><h3>Daftar Buku (<?= count($rows) ?>)</h3><div class="tablewrap"><table>
<thead><tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $b): ?><tr><td><b><?= e($b['judul']) ?></b></td><td><?= e($b['penulis']) ?></td><td><span class="badge b-info"><?= e($b['nama_kategori'] ?? '-') ?></span></td><td><?= e($b['rak']) ?></td>
<td><span class="badge <?= $b['stok'] > 0 ? 'b-ok' : 'b-bad' ?>"><?= (int)$b['stok'] ?></span></td>
<td class="actions"><a class="btn btn-sm btn-warn" href="?edit=<?= $b['id_book'] ?>">Edit</a>
<form method="post" onsubmit="return confirm('Hapus buku ini?')"><?= csrf_field() ?><input type="hidden" name="hapus" value="<?= $b['id_book'] ?>"><button class="btn btn-sm btn-bad">Hapus</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php';
