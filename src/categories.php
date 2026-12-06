<?php
require 'includes/functions.php'; roles(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        $pdo->prepare("DELETE FROM categories WHERE id_category=?")->execute([(int)$_POST['hapus']]);
        flash('Kategori dihapus.');
    } elseif (!empty($_POST['id'])) {
        $pdo->prepare("UPDATE categories SET nama_kategori=?,deskripsi=? WHERE id_category=?")
            ->execute([trim($_POST['nama']), trim($_POST['desk']), (int)$_POST['id']]);
        flash('Kategori diperbarui.');
    } else {
        $pdo->prepare("INSERT INTO categories(nama_kategori,deskripsi) VALUES(?,?)")
            ->execute([trim($_POST['nama']), trim($_POST['desk'])]);
        flash('Kategori ditambahkan.');
    }
    header('Location: categories.php'); exit;
}
$rows = $pdo->query("SELECT c.*,(SELECT COUNT(*) FROM books b WHERE b.id_category=c.id_category) jml FROM categories c ORDER BY nama_kategori")->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM categories WHERE id_category=?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}
$title = 'Kategori'; require 'includes/header.php';
?>
<div class="head"><div><h1>Kategori Buku</h1><p>Kelompokkan buku agar mudah dicari.</p></div></div>
<?php msg(); ?>
<div class="card"><h3><?= $edit ? '✏️ Edit Kategori' : '➕ Tambah Kategori' ?></h3><form method="post" class="form"><?= csrf_field() ?>
<input type="hidden" name="id" value="<?= e($edit['id_category'] ?? '') ?>">
<div class="s4"><label>Nama kategori</label><input name="nama" value="<?= e($edit['nama_kategori'] ?? '') ?>" required></div><div class="s6"><label>Deskripsi</label><input name="desk" value="<?= e($edit['deskripsi'] ?? '') ?>"></div>
<div class="s2 actions" style="align-self:end"><button class="btn" style="width:100%"><?= $edit ? '💾 Simpan' : '➕ Tambah' ?></button><?php if ($edit): ?><a href="categories.php" class="btn btn-ghost">Batal</a><?php endif; ?></div></form></div>
<div class="card"><div class="tablewrap"><table><thead><tr><th>Kategori</th><th>Deskripsi</th><th>Jumlah Buku</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['nama_kategori']) ?></b></td><td><?= e($r['deskripsi']) ?></td><td><span class="badge b-info"><?= $r['jml'] ?></span></td>
<td class="actions"><a class="btn btn-sm btn-warn" href="?edit=<?= $r['id_category'] ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus kategori? Buku di dalamnya menjadi tanpa kategori.')"><?= csrf_field() ?><input type="hidden" name="hapus" value="<?= $r['id_category'] ?>"><button class="btn btn-sm btn-bad">Hapus</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php';
