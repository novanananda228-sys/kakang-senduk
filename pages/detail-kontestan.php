<?php
require_once '../config/koneksi.php';$id=(int)($_GET['id']??0);$s=$conn->prepare("SELECT * FROM kontestan WHERE id=?");$s->bind_param('i',$id);$s->execute();$k=$s->get_result()->fetch_assoc();header_html('Detail Kontestan');
if(!$k){echo '<div class="empty-state">Kontestan tidak ditemukan.</div>';}else{?>
<div class="row g-4 align-items-start"><div class="col-md-5"><img class="profile-photo" src="<?= $k['foto']?'../uploads/'.e($k['foto']):'../assets/img/placeholder.svg' ?>" alt="Foto kontestan"></div><div class="col-md-7"><span class="badge badge-category"><?= e($k['kategori']) ?> · <?= e($k['nomor_peserta']) ?></span><h1 class="page-title mt-3"><?= e($k['nama']) ?></h1><p class="text-secondary"><?= e($k['asal_instansi']) ?></p><h5>Visi</h5><p><?= nl2br(e($k['visi'])) ?></p><h5>Misi</h5><p><?= nl2br(e($k['misi'])) ?></p><h5>Profil</h5><p><?= nl2br(e($k['deskripsi'])) ?></p><a class="btn btn-gold" href="voting.php">Ke Halaman Voting</a></div></div>
<?php } footer_html(); ?>
