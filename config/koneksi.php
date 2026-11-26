<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$conn = new mysqli("localhost", "root", "", "db_voting_kakang_senduk");
if ($conn->connect_error) die("Koneksi database gagal: " . htmlspecialchars($conn->connect_error));
$conn->set_charset("utf8mb4");

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go($url) { header("Location: $url"); exit; }
function logged_in() { return isset($_SESSION['user']); }
function require_login() { if (!logged_in()) { $_SESSION['flash']=['type'=>'warning','message'=>'Silakan login terlebih dahulu.']; go('../auth/login.php'); } }
function require_admin() { if (!logged_in() || ($_SESSION['user']['role'] ?? '') !== 'admin') { $_SESSION['flash']=['type'=>'danger','message'=>'Akses khusus administrator.']; go('../auth/login.php'); } }
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf() { if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Token keamanan tidak valid. Muat ulang halaman.'); } }
function voter_token_hash() {
    $name='voting_voter_token';
    $token=$_COOKIE[$name]??'';
    if(!preg_match('/\A[a-f0-9]{64}\z/',$token)){
        $token=bin2hex(random_bytes(32));
        $path=rtrim(str_replace('\\','/',dirname(dirname($_SERVER['SCRIPT_NAME']??'/'))),'/');
        $options=['expires'=>time()+63072000,'path'=>$path===''?'/':$path.'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax'];
        if(!setcookie($name,$token,$options)) throw new RuntimeException('Cookie identitas pemilih tidak dapat dibuat.');
        $_COOKIE[$name]=$token;
    }
    return hash('sha256',$token);
}
function flash($msg,$type='success') { $_SESSION['flash']=['message'=>$msg,'type'=>$type]; }
function show_flash() { if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="alert alert-'.e($f['type']).' alert-dismissible fade show">'.e($f['message']).'<button class="btn-close" data-bs-dismiss="alert"></button></div>'; unset($_SESSION['flash']); } }
function active_period($db) {
    $now=date('Y-m-d H:i:s');
    $s=$db->prepare("SELECT * FROM periode_voting WHERE status='Aktif' AND tanggal_mulai<=? AND tanggal_selesai>=? ORDER BY id DESC LIMIT 1");
    $s->bind_param("ss",$now,$now); $s->execute(); return $s->get_result()->fetch_assoc();
}
function page_prefix($admin=false) {
    return $admin || preg_match('~/(?:pages|auth)/~', $_SERVER['SCRIPT_NAME'] ?? '') ? '../' : '';
}
function header_html($title='Voting Kakang Senduk', $admin=false) {
    $pre=page_prefix($admin); $u=$_SESSION['user']??null;
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).'</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="'.$pre.'assets/css/style.css" rel="stylesheet"></head><body>';
    echo '<nav class="navbar navbar-expand-lg navbar-dark nav-main"><div class="container"><a class="navbar-brand fw-bold" href="'.$pre.'index.php">✦ KAKANG SENDUK</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">';
    if($admin) echo '<li><a class="nav-link" href="dashboard.php">Dashboard</a></li><li><a class="nav-link" href="kontestan.php">Kontestan</a></li><li><a class="nav-link" href="pemilih.php">Pemilih</a></li><li><a class="nav-link" href="hasil-voting.php">Hasil</a></li><li><a class="nav-link" href="periode.php">Periode</a></li>';
    else echo '<li><a class="nav-link" href="'.$pre.'pages/kontestan.php">Kontestan</a></li><li><a class="nav-link" href="'.$pre.'pages/voting.php">Voting</a></li><li><a class="nav-link" href="'.$pre.'pages/klasemen.php">Klasemen</a></li>';
    if($u){ if($u['role']==='admin'&&!$admin) echo '<li><a class="btn btn-gold btn-sm" href="'.$pre.'admin/dashboard.php">Panel Admin</a></li>'; echo '<li><span class="nav-link small">Halo, '.e($u['nama']).'</span></li><li><a class="btn btn-outline-light btn-sm" href="'.$pre.'auth/logout.php">Keluar</a></li>'; }
    else echo '<li><a class="nav-link" href="'.$pre.'auth/login.php">Masuk</a></li><li><a class="btn btn-gold btn-sm" href="'.$pre.'auth/register.php">Daftar</a></li>';
    echo '</ul></div></div></nav><main class="container py-4">'; show_flash();
}
function footer_html($admin=false) {
    $pre=page_prefix($admin);
    echo '</main><footer class="footer text-center py-4 mt-5">© '.date('Y').' Pemilihan Kakang Senduk Ponorogo · Projek Pembelajaran Web Development</footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="'.$pre.'assets/js/script.js"></script></body></html>';
}
