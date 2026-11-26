<?php
require_once '../config/koneksi.php';require_admin();header_html('Hasil Voting',true);?>
<h1 class="page-title mb-3">Hasil Voting</h1>
<?php foreach(['Kakang','Senduk'] as $cat):?><div class="panel mb-4"><h4><?= e($cat) ?></h4><?php $s=$conn->prepare("SELECT k.nomor_peserta,k.nama,COUNT(v.id) total FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id WHERE k.kategori=? GROUP BY k.id ORDER BY total DESC");$s->bind_param('s',$cat);$s->execute();$rs=$s->get_result();?><div class="table-responsive"><table class="table"><thead><tr><th>Ranking</th><th>Nomor</th><th>Nama</th><th>Jumlah Suara</th></tr></thead><tbody><?php $i=1;while($r=$rs->fetch_assoc()):?><tr><td><?= $i++ ?></td><td><?= e($r['nomor_peserta']) ?></td><td><?= e($r['nama']) ?></td><td><?= (int)$r['total'] ?></td></tr><?php endwhile;?></tbody></table></div></div><?php endforeach;?>
<?php footer_html(true); ?>
