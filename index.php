<?php
require_once 'config/koneksi.php';

$kontestan = (int)$conn->query("SELECT COUNT(*) AS total FROM kontestan")->fetch_assoc()['total'];
$pemilih = (int)$conn->query("SELECT COUNT(*) AS total FROM users WHERE role='pemilih'")->fetch_assoc()['total'];
$suara = (int)$conn->query("SELECT COUNT(*) AS total FROM voting")->fetch_assoc()['total'];
$featured = $conn->query("SELECT id,nomor_peserta,nama,kategori,foto,asal_instansi FROM kontestan ORDER BY kategori,nomor_peserta LIMIT 4");

header_html('Pemilihan Kakang Senduk Ponorogo');
?>
<section class="hero p-4 p-md-5 mb-4">
  <div class="row align-items-center g-4 py-lg-3">
    <div class="col-lg-7">
      <span class="eyebrow">DUTA WISATA PONOROGO</span>
      <h1 class="mt-3 mb-3">Kenali budaya.<br><span class="gold-text">Pilih inspirasi.</span></h1>
      <p class="lead mb-4">Dukung generasi muda yang siap mengenalkan pesona, budaya, dan keramahan Ponorogo kepada dunia.</p>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-gold px-4 py-2" href="pages/kontestan.php">Lihat Kontestan</a>
        <a class="btn btn-outline-light px-4 py-2" href="pages/voting.php">Voting Sekarang</a>
        <a class="btn btn-link text-white text-decoration-none px-3 py-2" href="pages/klasemen.php">Lihat Klasemen <span aria-hidden="true">→</span></a>
      </div>
    </div>
    <div class="col-lg-5 d-none d-lg-block">
      <div class="hero-emblem" aria-label="Kakang Senduk Ponorogo">
        <span aria-hidden="true">✦</span>
        <span>KAKANG<br>&amp; SENDUK</span>
        <small>PONOROGO</small>
      </div>
    </div>
  </div>
</section>

<section class="row g-3 mb-4" aria-label="Ringkasan pemilihan">
  <div class="col-4"><div class="stat-card"><div class="stat-label">Kontestan</div><div class="stat-number"><?= $kontestan ?></div></div></div>
  <div class="col-4"><div class="stat-card"><div class="stat-label">Akun Pemilih</div><div class="stat-number"><?= $pemilih ?></div></div></div>
  <div class="col-4"><div class="stat-card"><div class="stat-label">Suara Masuk</div><div class="stat-number"><?= $suara ?></div></div></div>
</section>

<section class="panel mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <span class="eyebrow text-gold-dark">INFORMASI PEMILIHAN</span>
      <h2 class="h4 mt-2 mb-1">Voting Selalu Tersedia</h2>
      <p class="text-secondary mb-0">Anda dapat memberikan suara kapan saja. Tidak perlu menunggu periode voting.</p>
    </div>
    <span class="badge rounded-pill text-bg-success px-3 py-2">SELALU DIBUKA</span>
  </div>
</section>

<section>
  <div class="section-heading">
    <div><span class="eyebrow text-gold-dark">GENERASI INSPIRATIF</span><h2 class="h2">Kenali Kontestan</h2></div>
    <a class="btn btn-outline-dark" href="pages/kontestan.php">Semua Kontestan <span aria-hidden="true">→</span></a>
  </div>
  <div class="row g-3">
    <?php if ($featured->num_rows): ?>
      <?php while ($k = $featured->fetch_assoc()): ?>
        <div class="col-sm-6 col-lg-3">
          <article class="candidate-card">
            <img src="<?= $k['foto'] ? 'uploads/' . e($k['foto']) : 'assets/img/placeholder.svg' ?>" alt="Foto <?= e($k['nama']) ?>">
            <div class="p-3">
              <span class="badge badge-category"><?= e($k['kategori']) ?> · <?= e($k['nomor_peserta']) ?></span>
              <h5 class="mt-2 mb-1"><?= e($k['nama']) ?></h5>
              <p class="small text-secondary mb-3"><?= e($k['asal_instansi'] ?: 'Kontestan Kakang Senduk') ?></p>
              <a class="btn btn-outline-dark btn-sm w-100" href="pages/detail-kontestan.php?id=<?= (int)$k['id'] ?>">Lihat Profil</a>
            </div>
          </article>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12"><div class="empty-state">Kontestan akan ditampilkan di sini setelah data ditambahkan.</div></div>
    <?php endif; ?>
  </div>
</section>
<?php footer_html(); ?>
