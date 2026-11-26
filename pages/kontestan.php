<?php
require_once '../config/koneksi.php'; header_html('Daftar Kontestan');
$cat=$_GET['kategori']??'';$q=trim($_GET['q']??'');$sql="SELECT * FROM kontestan WHERE 1=1";$types='';$vals=[];
if(in_array($cat,['Kakang','Senduk'],true)){$sql.=" AND kategori=?";$types.='s';$vals[]=$cat;}
if($q!==''){$sql.=" AND (nama LIKE ? OR nomor_peserta LIKE ? OR asal_instansi LIKE ?)";$types.='sss';$like="%$q%";array_push($vals,$like,$like,$like);}
$sql.=" ORDER BY kategori,nomor_peserta";$s=$conn->prepare($sql);if($types)$s->bind_param($types,...$vals);$s->execute();$rows=$s->get_result();
?>
<div class="section-heading"><div><span class="eyebrow text-gold-dark">KENALI PARA PESERTA</span><h1 class="page-title">Daftar Kontestan</h1></div></div>
<form class="row g-2 mb-4"><div class="col-md-6"><input class="form-control" name="q" placeholder="Cari nama atau nomor peserta..." value="<?= e($q) ?>"></div><div class="col-md-3"><select class="form-select" name="kategori"><option value="">Semua kategori</option><option <?= $cat==='Kakang'?'selected':'' ?>>Kakang</option><option <?= $cat==='Senduk'?'selected':'' ?>>Senduk</option></select></div><div class="col-md-3 d-grid"><button class="btn btn-dark">Cari Kontestan</button></div></form>
<div class="row g-3"><?php if($rows->num_rows):while($k=$rows->fetch_assoc()):?><div class="col-sm-6 col-lg-3"><div class="candidate-card"><img src="<?= $k['foto']?'../uploads/'.e($k['foto']):'../assets/img/placeholder.svg' ?>" alt="Foto <?= e($k['nama']) ?>"><div class="p-3"><span class="badge badge-category"><?= e($k['kategori']) ?> · <?= e($k['nomor_peserta']) ?></span><h5 class="mt-2"><?= e($k['nama']) ?></h5><p class="small text-secondary"><?= e($k['asal_instansi']) ?></p><a class="btn btn-outline-dark btn-sm w-100" href="detail-kontestan.php?id=<?= (int)$k['id'] ?>">Lihat Detail</a></div></div></div><?php endwhile;else:?><div class="col-12"><div class="empty-state">Kontestan belum tersedia.</div></div><?php endif;?></div>
<?php footer_html(); ?>
