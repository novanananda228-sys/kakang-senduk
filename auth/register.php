<?php
require_once '../config/koneksi.php';
if(logged_in()) go('../index.php');
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$nama=trim($_POST['nama']??'');$email=strtolower(trim($_POST['email']??''));$hp=trim($_POST['no_hp']??'');$pw=$_POST['password']??'';
 if($nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$hp===''||strlen($pw)<8){flash('Lengkapi data dengan benar. Password minimal 8 karakter.','danger');}
 else{$s=$conn->prepare("INSERT INTO users(nama,email,no_hp,password) VALUES(?,?,?,?)");$hash=password_hash($pw,PASSWORD_DEFAULT);$s->bind_param('ssss',$nama,$email,$hp,$hash);if($s->execute()) {flash('Registrasi berhasil. Silakan login.');go('login.php');} else flash('Email sudah terdaftar atau data tidak valid.','danger');}
}
header_html('Registrasi Pemilih'); ?>
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow text-gold-dark">AKUN PEMILIH</span><h2 class="page-title mt-2">Buat Akun</h2><p class="text-secondary">Daftar untuk berpartisipasi dalam pemilihan.</p>
<form method="post" class="needs-validation" novalidate><input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="nama" required maxlength="100"></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
<div class="mb-3"><label class="form-label">Nomor HP</label><input class="form-control" name="no_hp" required></div>
<div class="mb-3"><label class="form-label">Password (minimal 8 karakter)</label><input class="form-control" type="password" name="password" minlength="8" required></div>
<button class="btn btn-gold w-100">Daftar Sekarang</button></form><p class="small text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Login</a></p></div></div>
<?php footer_html(); ?>
