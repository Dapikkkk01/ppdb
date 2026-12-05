<?php
require_once __DIR__ . '/includes/bootstrap.php';
$result = $_SESSION['registration_result'] ?? null;
unset($_SESSION['registration_result']);
$pageTitle = 'Pendaftaran Berhasil - PPDB';
require __DIR__ . '/includes/header.php';
?>
<main class="result-page"><div class="container result-container">
 <?php if (!$result): ?>
  <section class="result-card result-empty"><div class="result-icon">i</div><h1>Belum ada hasil pendaftaran</h1><p>Silakan isi formulir pendaftaran terlebih dahulu. Halaman hasil hanya menampilkan data setelah proses penyimpanan berhasil.</p><a href="form.php" class="btn btn-primary">Buka Formulir Pendaftaran</a></section>
 <?php else: ?>
  <div class="success-kicker"><span class="success-check">✓</span> PENDAFTARAN BERHASIL</div>
  <section class="result-card"><div class="result-card-head"><div><span class="eyebrow eyebrow-dark">SMK PGRI 2 PONOROGO</span><h1>Terima kasih, <?= h($result['nama_lengkap']) ?>.</h1><p>Data pendaftaran Anda berhasil disimpan ke database.</p></div><div class="result-stamp">PPDB<br><b>✓</b></div></div>
   <div class="result-meta"><span>Nomor registrasi</span><strong>PPDB-<?= str_pad((string)$result['id'], 5, '0', STR_PAD_LEFT) ?></strong></div>
   <div class="result-details"><div><small>Nama lengkap</small><b><?= h($result['nama_lengkap']) ?></b></div><div><small>NISN</small><b><?= h($result['nisn']) ?></b></div><div><small>Pilihan jurusan</small><b><span class="major-pill"><?= h($result['jurusan']) ?> - <?= h($result['nama_jurusan'] ?? jurusan_options()[$result['jurusan']] ?? $result['jurusan']) ?></span></b></div><div><small>Waktu pendaftaran</small><b><?= h($result['tanggal_daftar']) ?></b></div></div>
   <div class="saved-note"><span>✓</span><p><b>Data telah tersimpan.</b><br>Informasi pendaftaran di atas merupakan ringkasan data yang berhasil dicatat oleh sistem.</p></div>
   <div class="result-actions"><a href="index.php" class="btn btn-outline-secondary">Kembali ke Beranda</a><button onclick="window.print()" class="btn btn-primary">Cetak Bukti <span>↗</span></button></div>
  </section>
  <p class="result-footnote">Simpan informasi pendaftaran ini sebagai catatan pribadi.</p>
 <?php endif; ?>
</div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
