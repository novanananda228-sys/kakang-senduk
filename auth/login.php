<?php
require_once '../config/koneksi.php';
if(logged_in()) go(($_SESSION['user']['role']==='admin'?'../admin/dashboard.php':'../index.php'));
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$email=strtolower(trim($_POST['email']??''));$pw=$_POST['password']??'';$s=$conn->prepare("SELECT id,nama,email,password,role FROM users WHERE email=?");$s->bind_param('s',$email);$s->execute();$u=$s->get_result()->fetch_assoc();
 if($u&&password_verify($pw,$u['password'])){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'nama'=>$u['nama'],'email'=>$u['email'],'role'=>$u['role']];flash('Selamat datang, '.$u['nama'].'!');go($u['role']==='admin'?'../admin/dashboard.php':'../index.php');}
 flash('Email atau password salah.','danger');
}
header_html('Login'); ?>
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow text-gold-dark">SELAMAT DATANG</span><h2 class="page-title mt-2">Login Pemilih</h2><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-gold w-100">Masuk</button></form><p class="small text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar</a></p></div></div>
<?php footer_html(); ?>
