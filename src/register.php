<?php
require 'includes/functions.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (strlen($_POST['pass']) < 8) throw new Exception('Password minimal 8 karakter.');
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO users(nama,username,email,password,role) VALUES(?,?,?,?,'anggota')")
            ->execute([trim($_POST['nama']), trim($_POST['username']), trim($_POST['email']), password_hash($_POST['pass'], PASSWORD_DEFAULT)]);
        $uid = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO members(id_user,nomor_anggota,nama,email,tanggal_daftar) VALUES(?,?,?,?,CURDATE())")
            ->execute([$uid, 'AGT' . date('ymdHis'), trim($_POST['nama']), trim($_POST['email'])]);
        $pdo->commit();
        flash('Registrasi berhasil, silakan login.');
        header('Location: login.php'); exit;
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $err = $ex instanceof PDOException ? 'Username atau email sudah digunakan.' : $ex->getMessage();
    }
}
$title = 'Daftar'; $guest = true; require 'includes/header.php';
?>
<div class="auth-box">
  <div class="auth-art"><div class="big">🎓</div><h2>Jadi anggota perpustakaan</h2><p>Cari buku favorit dan pantau pinjamanmu kapan saja.</p></div>
  <div class="auth-form">
    <h3>Daftar Anggota</h3><p class="sub">Isi data berikut untuk membuat akun</p>
    <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <div class="field"><label>Nama lengkap</label><input name="nama" required></div>
      <div class="field"><label>Username</label><input name="username" required></div>
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
      <div class="field"><label>Password (min. 8 karakter)</label><input type="password" name="pass" required></div>
      <button class="btn" style="width:100%">Daftar</button>
    </form>
    <p style="text-align:center;margin:16px 0 0">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>
</div>
<?php require 'includes/footer.php';
