<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'PPDB - SMK PGRI 2 Ponorogo';
$jurusanOptions = jurusan_options();
$programDescriptions = [
    'RPL' => 'Mempelajari pengembangan perangkat lunak, pemrograman, perancangan aplikasi, dan basis data.',
    'TKJ' => 'Mempelajari perangkat komputer, instalasi, konfigurasi, dan dasar jaringan komputer.',
    'DKV' => 'Mempelajari komunikasi visual, desain grafis, ilustrasi, dan pengolahan media kreatif.',
    'TSM' => 'Mempelajari perawatan, perbaikan, dan teknologi sepeda motor.',
    'TKR' => 'Mempelajari perawatan, perbaikan, dan sistem kendaraan ringan.',
    'TAB' => 'Mempelajari pengoperasian, perawatan, dan perbaikan alat berat.',
    'TPL' => 'Mempelajari teknik penyambungan logam dan keselamatan kerja pengelasan.',
    'TPM' => 'Mempelajari proses pemesinan dan pembuatan komponen menggunakan mesin perkakas.',
    'TBKR' => 'Mempelajari perbaikan dan perawatan bodi serta rangka kendaraan ringan.',
];
$programMarks = ['RPL' => '{ }', 'TKJ' => '⌁', 'DKV' => '✎', 'TSM' => '⚙', 'TKR' => '◉', 'TAB' => '⚒', 'TPL' => '⌁', 'TPM' => '⚙', 'TBKR' => '▰'];
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero-section">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> PENERIMAAN PESERTA DIDIK BARU</span>
        <h1>Tidak tertib <span>tidak baik</span></h1>
        <p class="hero-description">Ayo daftar di sterida! segera sebelum kehabisan slot jurusan! dengan sterida membangun generasi tertib dan disiplin serta didikan <strong>sekolah industri berbasis pondok pesantren</strong></p>
        <div class="hero-actions">
          <a class="btn btn-primary btn-lg" href="form.php">Daftar Sekarang <span aria-hidden="true">&rarr;</span></a>
          <a class="btn btn-outline-light btn-lg" href="#program">Lihat Program Keahlian</a>
        </div>
        <div class="hero-note"><span class="note-check">✓</span> Formulir digital · Data tersimpan di database sekolah</div>
      </div>
      <div class="hero-visual" aria-label="Identitas SMK PGRI 2 Ponorogo">
        <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
        <div class="visual-glow"></div>
        <div class="visual-card main-visual-card">
          <div class="visual-card-top"><span class="visual-icon">✦</span><span class="mini-status">PENDAFTARAN ONLINE</span></div>
          <div class="visual-symbol"><img src="assets/images/logo-pgri.png" alt="Lambang resmi SMK PGRI 2 Ponorogo"></div>
          <div class="visual-school">SEKOLAH INDUSTRI<br>BERBASIS PONDOK PESANTREN</div>
          <div class="visual-line"></div>
          <div class="visual-bottom"><span>PPDB</span><span>OPEN REGISTRATION</span></div>
        </div>
        <div class="floating-chip chip-top"><span class="chip-icon">01</span><span><b>Isi data diri</b><small>Formulir sederhana</small></span></div>
        <div class="floating-chip chip-bottom"><span class="chip-icon chip-green">✓</span><span><b>Konfirmasi data</b><small>Periksa sebelum dikirim</small></span></div>
        <div class="visual-caption">MASA DEPAN DIMULAI DARI SINI</div>
      </div>
    </div>
    <div class="hero-decoration decoration-one"></div><div class="hero-decoration decoration-two"></div>
  </section>

  <section class="trust-strip"><div class="container trust-inner"><span>ALUR PENDAFTARAN</span><div><b>01</b> Isi formulir</div><i></i><div><b>02</b> Periksa data</div><i></i><div><b>03</b> Konfirmasi</div><i></i><div><b>04</b> Pendaftaran tersimpan</div></div></section>

  <section class="section section-program" id="program">
    <div class="container">
      <div class="section-heading"><span class="eyebrow eyebrow-dark">PILIH MASA DEPANMU</span><h2>Program keahlian</h2><p>Pilih salah satu program keahlian yang tersedia pada formulir pendaftaran.</p></div>
      <div class="row g-4 program-row">
        <?php $loopIndex = 0; foreach ($jurusanOptions as $code => $name): ?>
          <div class="col-md-6"><article class="program-card <?= $loopIndex % 2 === 0 ? 'program-rpl' : 'program-tkj' ?>"><div class="program-top"><span class="program-number"><?= sprintf('%02d', $loopIndex + 1) ?> / <?= h($code) ?></span><span class="program-mark"><?= h($programMarks[$code]) ?></span></div><div class="program-content"><div class="program-icon"><img src="assets/images/jurusan/<?= h($code) ?>.svg" alt=""></div><h3><?= h($name) ?></h3><p><?= h($programDescriptions[$code]) ?></p><a href="form.php?jurusan=<?= h($code) ?>">Pilih <?= h($code) ?> <span>↗</span></a></div></article></div>
          <?php $loopIndex++; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-section"><div class="container cta-inner"><div><span class="eyebrow">LANGKAH SELANJUTNYA</span><h2>Siap menjadi bagian dari kami?</h2><p>Lengkapi identitasmu dan pastikan data sudah benar sebelum mengirim pendaftaran.</p></div><a class="btn btn-primary btn-lg" href="form.php">Mulai Pendaftaran <span>→</span></a></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
