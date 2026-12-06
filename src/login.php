<?php
require 'includes/functions.php';
if (!empty($_SESSION['user'])) { header('Location: index.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $s->execute([trim($_POST['user']), trim($_POST['user'])]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['pass'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id_user' => $u['id_user'], 'nama' => $u['nama'], 'role' => $u['role']];
        header('Location: index.php'); exit;
    }
    $err = 'Username/email atau password salah.';
}
$title = 'Masuk'; $guest = true; require 'includes/header.php';
?>
<div class="auth-box">
  <div class="auth-art"><div class="big">📚</div><h2>Selamat datang di Website Perpustakaan</h2><p>Kelola koleksi buku, anggota, peminjaman, dan denda dengan mudah.</p></div>
  <div class="auth-form">
    <h3>Masuk</h3><p class="sub">Silakan login untuk melanjutkan</p>
    <?php msg(); if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <div class="field"><label>Username / Email</label><input name="user" required autofocus></div>
      <div class="field"><label>Password</label><input type="password" name="pass" required></div>
      <button class="btn" style="width:100%">Masuk</button>
    </form>
    <p style="text-align:center;margin:16px 0 0">Belum punya akun? <a href="register.php">Daftar anggota</a></p>
    <div class="demo"><b>Akun demo:</b><br>admin / admin123<br>petugas / petugas123<br>anggota / anggota123</div>
  </div>
</div>
<?php require 'includes/footer.php';
