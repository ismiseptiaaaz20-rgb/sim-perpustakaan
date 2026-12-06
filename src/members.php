<?php
require 'includes/functions.php'; roles(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['toggle'])) {
            $pdo->prepare("UPDATE members SET status=IF(status='aktif','nonaktif','aktif') WHERE id_member=?")->execute([(int)$_POST['toggle']]);
            flash('Status anggota diperbarui.');
        } elseif (isset($_POST['hapus'])) {
            $s = $pdo->prepare("SELECT id_user FROM members WHERE id_member=?");
            $s->execute([(int)$_POST['hapus']]);
            $member = $s->fetch();
            if (!$member) throw new Exception('Anggota tidak ditemukan.');
            if ($member['id_user'] !== null) throw new Exception('Anggota dengan akun login tidak dapat dihapus. Nonaktifkan statusnya.');
            $s = $pdo->prepare("SELECT COUNT(*) FROM borrowing WHERE id_member=?");
            $s->execute([(int)$_POST['hapus']]);
            if ($s->fetchColumn()) throw new Exception('Anggota dengan riwayat peminjaman tidak dapat dihapus. Nonaktifkan statusnya.');
            $pdo->prepare("DELETE FROM members WHERE id_member=?")->execute([(int)$_POST['hapus']]);
            flash('Anggota dihapus.');
        } elseif (!empty($_POST['id'])) {
            $pdo->beginTransaction();
            $s = $pdo->prepare("SELECT id_user FROM members WHERE id_member=? FOR UPDATE");
            $s->execute([(int)$_POST['id']]);
            $member = $s->fetch();
            if (!$member) throw new Exception('Anggota tidak ditemukan.');
            $pdo->prepare("UPDATE members SET nomor_anggota=?,nama=?,email=?,no_hp=?,alamat=? WHERE id_member=?")
                ->execute([trim($_POST['nomor']), trim($_POST['nama']), trim($_POST['email']), trim($_POST['hp']), trim($_POST['alamat']), (int)$_POST['id']]);
            if ($member['id_user'] !== null) {
                $pdo->prepare("UPDATE users SET nama=?,email=? WHERE id_user=?")
                    ->execute([trim($_POST['nama']), trim($_POST['email']), $member['id_user']]);
            }
            $pdo->commit();
            flash('Data anggota diperbarui.');
        } else {
            $pdo->prepare("INSERT INTO members(nomor_anggota,nama,email,no_hp,alamat,tanggal_daftar) VALUES(?,?,?,?,?,CURDATE())")
                ->execute([trim($_POST['nomor']), trim($_POST['nama']), trim($_POST['email']), trim($_POST['hp']), trim($_POST['alamat'])]);
            flash('Anggota ditambahkan.');
        }
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if ($ex->getCode() !== '23000') throw $ex;
        flash('Gagal menyimpan: nomor anggota sudah dipakai atau data masih digunakan.', 'danger');
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash($ex->getMessage(), 'danger');
    }
    header('Location: members.php'); exit;
}
$rows = $pdo->query("SELECT * FROM members ORDER BY id_member DESC")->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM members WHERE id_member=?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}
$title = 'Anggota'; require 'includes/header.php';
?>
<div class="head"><div><h1>Data Anggota</h1><p>Kelola anggota perpustakaan.</p></div></div>
<?php msg(); ?>
<div class="card"><h3><?= $edit ? '✏️ Edit Anggota' : '➕ Tambah Anggota' ?></h3><form method="post" class="form"><?= csrf_field() ?>
<input type="hidden" name="id" value="<?= e($edit['id_member'] ?? '') ?>">
<div class="s3"><label>No. anggota</label><input name="nomor" value="<?= e($edit['nomor_anggota'] ?? 'AGT' . date('ymdHi')) ?>" required></div>
<div class="s3"><label>Nama</label><input name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div><div class="s3"><label>Email</label><input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></div>
<div class="s3"><label>Telepon</label><input name="hp" value="<?= e($edit['no_hp'] ?? '') ?>"></div><div class="s8"><label>Alamat</label><input name="alamat" value="<?= e($edit['alamat'] ?? '') ?>"></div>
<div class="s4 actions" style="align-self:end"><button class="btn">💾 Simpan</button><?php if ($edit): ?><a href="members.php" class="btn btn-ghost">Batal</a><?php endif; ?></div></form></div>
<div class="card"><h3>Daftar Anggota (<?= count($rows) ?>)</h3><div class="tablewrap"><table>
<thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Terdaftar</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nomor_anggota']) ?></td><td><b><?= e($r['nama']) ?></b></td><td><?= e($r['email']) ?></td><td><?= e($r['no_hp']) ?></td><td><?= tgl($r['tanggal_daftar']) ?></td>
<td><span class="badge <?= $r['status'] === 'aktif' ? 'b-ok' : 'b-bad' ?>"><?= e($r['status']) ?></span></td>
<td class="actions"><a class="btn btn-sm btn-warn" href="?edit=<?= $r['id_member'] ?>">Edit</a><form method="post"><?= csrf_field() ?><input type="hidden" name="toggle" value="<?= $r['id_member'] ?>"><button class="btn btn-sm btn-ghost"><?= $r['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
<?php if ($r['id_user'] === null): ?><form method="post" onsubmit="return confirm('Hapus anggota ini? Anggota dengan riwayat peminjaman tidak bisa dihapus.')"><?= csrf_field() ?><input type="hidden" name="hapus" value="<?= $r['id_member'] ?>"><button class="btn btn-sm btn-bad">Hapus</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php';
