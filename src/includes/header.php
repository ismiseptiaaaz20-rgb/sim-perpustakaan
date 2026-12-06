<?php
require_once __DIR__ . '/functions.php';
$u = $_SESSION['user'] ?? null;
$cur = basename($_SERVER['PHP_SELF']);
$menu = [
    ['index.php', 'Dashboard', '🏠', ['admin', 'petugas', 'anggota']],
    ['catalog.php', 'Katalog Buku', '📖', ['admin', 'petugas', 'anggota']],
    ['books.php', 'Data Buku', '📚', ['admin', 'petugas']],
    ['categories.php', 'Kategori', '🏷️', ['admin']],
    ['members.php', 'Anggota', '👥', ['admin', 'petugas']],
    ['borrowing.php', 'Peminjaman', '📤', ['admin', 'petugas']],
    ['returns.php', 'Pengembalian', '📥', ['admin', 'petugas']],
    ['reports.php', 'Laporan', '📊', ['admin', 'petugas']],
];
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Website Perpustakaan') ?> · Website Perpustakaan</title>
<link rel="stylesheet" href="assets/style.css">
</head><body>
<?php if ($u && empty($guest)): ?>
<div class="app">
  <aside class="side">
    <a class="brand" href="index.php"><span class="logo">📚</span><span>Website<br>Perpustakaan</span></a>
    <nav>
      <?php foreach ($menu as [$url, $nama, $ikon, $izin]) { if (in_array($u['role'], $izin, true)) { ?>
        <a href="<?= $url ?>" class="<?= $cur === $url ? 'active' : '' ?>"><span><?= $ikon ?></span><?= e($nama) ?></a>
      <?php } } ?>
    </nav>
    <div class="user">
      <div class="avatar"><?= e(mb_strtoupper(mb_substr($u['nama'], 0, 1))) ?></div>
      <div><b><?= e($u['nama']) ?></b><small><?= e(ucfirst($u['role'])) ?></small></div>
      <a href="logout.php" title="Keluar">⏻</a>
    </div>
  </aside>
  <main class="main">
<?php else: ?>
<main class="auth">
<?php endif; ?>
