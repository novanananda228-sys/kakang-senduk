<?php
require_once '../config/koneksi.php';header_html('Voting');
?>
<h1 class="page-title">Berikan Suara Anda</h1><p class="text-secondary">Tidak perlu login. Anda dapat memberikan suara berkali-kali kepada kontestan mana pun. Setiap klik “Vote” menambahkan satu suara.</p>
<div class="alert alert-success">Voting selalu tersedia. Silakan pilih kontestan favorit Anda.</div>
<div class="row g-3"><?php foreach(['Kakang','Senduk'] as $cat):?><div class="col-lg-6"><div class="panel"><h3><?= e($cat) ?></h3><?php
$s=$conn->prepare("SELECT id,nomor_peserta,nama,foto,asal_instansi FROM kontestan WHERE kategori=? ORDER BY nomor_peserta");$s->bind_param('s',$cat);$s->execute();$list=$s->get_result();if(!$list->num_rows)echo '<p class="text-secondary">Belum ada kontestan untuk kategori ini.</p>';
while($k=$list->fetch_assoc()):?><form method="post" action="../proses/simpan-voting.php" class="d-flex align-items-center gap-3 border rounded-3 p-2 mb-2"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="kontestan_id" value="<?= (int)$k['id'] ?>"><div class="flex-grow-1"><strong><?= e($k['nomor_peserta']) ?> · <?= e($k['nama']) ?></strong><div class="small text-secondary"><?= e($k['asal_instansi']) ?></div></div><button class="btn btn-gold btn-sm" data-confirm="Tambahkan satu suara untuk <?= e($k['nama']) ?>?">Vote</button></form><?php endwhile;?></div></div><?php endforeach;?></div>
<?php footer_html(); ?>
