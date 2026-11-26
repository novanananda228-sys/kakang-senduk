<?php
require_once '../config/koneksi.php';require_admin();header_html('Dashboard Admin',true);
function count_rows($db,$table){return (int)$db->query("SELECT COUNT(*) n FROM `$table`")->fetch_assoc()['n'];}
$kont=count_rows($conn,'kontestan');$users=count_rows($conn,'users');$vk=(int)$conn->query("SELECT COUNT(*) n FROM voting WHERE kategori='Kakang'")->fetch_assoc()['n'];$vs=(int)$conn->query("SELECT COUNT(*) n FROM voting WHERE kategori='Senduk'")->fetch_assoc()['n'];$p=active_period($conn);
?>
<span class="eyebrow text-gold-dark">PANEL PENGELOLA</span><h1 class="page-title mb-4">Dashboard Administrator</h1><div class="row g-3 mb-4">
<?php foreach([['Total Kontestan',$kont],['Total Akun',$users],['Suara Kakang',$vk],['Suara Senduk',$vs]] as $item):?><div class="col-6 col-lg-3"><div class="stat-card admin-stat"><div class="stat-label"><?= e($item[0]) ?></div><div class="stat-number"><?= $item[1] ?></div></div></div><?php endforeach;?></div>
<div class="panel"><h5>Akses Voting</h5><span class="badge text-bg-success">SELALU DIBUKA</span><p class="text-secondary mt-2">Voting tidak dibatasi oleh jadwal periode.</p><?php if($p):?><p class="small text-secondary">Periode informasi: <?= e($p['nama_periode']) ?> · <?= e($p['tanggal_mulai']) ?> s.d. <?= e($p['tanggal_selesai']) ?></p><?php endif;?><div class="d-flex flex-wrap gap-2 mt-3"><a class="btn btn-gold" href="kontestan.php">Kelola Kontestan</a><a class="btn btn-outline-dark" href="periode.php">Atur Periode</a><a class="btn btn-outline-dark" href="hasil-voting.php">Lihat Hasil</a></div></div>
<?php footer_html(true); ?>
