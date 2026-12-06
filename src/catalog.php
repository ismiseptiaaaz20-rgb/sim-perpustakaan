<?php
require 'includes/functions.php'; login_required();
$q = trim($_GET['q'] ?? ''); $cat = (int)($_GET['cat'] ?? 0);
$sql = "SELECT b.*,c.nama_kategori FROM books b LEFT JOIN categories c ON c.id_category=b.id_category WHERE (b.judul LIKE ? OR b.penulis LIKE ?)";
$p = ["%$q%", "%$q%"];
if ($cat) { $sql .= " AND b.id_category=?"; $p[] = $cat; }
$s = $pdo->prepare($sql . " ORDER BY b.judul"); $s->execute($p); $rows = $s->fetchAll();
$cats = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();
$title = 'Katalog Buku'; require 'includes/header.php';
?>
<div class="head"><div><h1>Katalog Buku</h1><p><?= count($rows) ?> buku ditemukan</p></div></div>
<form class="searchbar"><input name="q" value="<?= e($q) ?>" placeholder="🔍 Cari judul atau penulis...">
<select name="cat"><option value="0">Semua kategori</option><?php foreach ($cats as $c): ?><option value="<?= $c['id_category'] ?>" <?= $cat == $c['id_category'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select>
<button class="btn">Cari</button></form>
<div class="grid books"><?php foreach ($rows as $b): ?>
<div class="card book"><div class="cover" style="<?= cover_style($b['id_book']) ?>"><?= e(mb_strtoupper(mb_substr($b['judul'], 0, 1))) ?>
<span class="badge <?= $b['stok'] > 0 ? 'b-ok' : 'b-bad' ?>"><?= $b['stok'] > 0 ? 'Tersedia' : 'Habis' ?></span></div>
<div class="body"><span class="badge b-info" style="align-self:flex-start"><?= e($b['nama_kategori'] ?? 'Umum') ?></span>
<h4><?= e($b['judul']) ?></h4><div class="by"><?= e($b['penulis']) ?> · <?= e($b['tahun_terbit']) ?></div>
<div class="desc"><?= e($b['deskripsi']) ?></div>
<div class="meta"><span>Rak <?= e($b['rak']) ?></span><span>Stok: <b><?= (int)$b['stok'] ?></b></span></div></div></div>
<?php endforeach; if (!$rows): ?><div class="card empty" style="grid-column:1/-1">Tidak ada buku yang cocok.</div><?php endif; ?></div>
<?php require 'includes/footer.php';
