<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Formulir Pendaftaran - PPDB';
$old = $_SESSION['old_input'] ?? [];
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['old_input'], $_SESSION['form_errors']);
$selectedJurusan = $_GET['jurusan'] ?? ($old['jurusan'] ?? '');
$jurusanOptions = jurusan_options();
if (!is_string($selectedJurusan) || !array_key_exists($selectedJurusan, $jurusanOptions)) $selectedJurusan = '';
require __DIR__ . '/includes/header.php';
?>
<main class="form-page"><div class="container form-container">
  <div class="form-intro"><a href="index.php" class="back-link">← Kembali ke halaman utama</a><span class="eyebrow eyebrow-dark">FORMULIR PPDB</span><h1>Data calon peserta didik</h1><p>Isi seluruh kolom dengan data yang benar. Kolom bertanda <span class="required-star">*</span> wajib diisi.</p></div>
  <?php if ($errors): ?><div class="alert alert-danger form-alert" role="alert"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form id="registrationForm" action="proses_pendaftaran.php" method="post" novalidate>
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="konfirmasi" id="konfirmasi" value="0">
    <section class="form-card"><div class="form-card-heading"><span class="step-number">01</span><div><h2>Identitas pribadi</h2><p>Informasi dasar calon peserta didik</p></div></div>
      <div class="row g-3">
        <div class="col-md-7"><label for="nama_lengkap" class="form-label">Nama lengkap <span class="required-star">*</span></label><input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" maxlength="100" required autocomplete="name" placeholder="Masukkan nama lengkap" value="<?= h($old['nama_lengkap'] ?? '') ?>"><div class="form-hint" id="namaFeedback">Nama akan ditampilkan pada ringkasan pendaftaran.</div></div>
        <div class="col-md-5"><label for="nisn" class="form-label">NISN <span class="required-star">*</span></label><input type="text" class="form-control" id="nisn" name="nisn" inputmode="numeric" autocomplete="off" minlength="10" maxlength="10" pattern="[0-9]{10}" required placeholder="10 digit NISN" value="<?= h($old['nisn'] ?? '') ?>"><div class="form-hint" id="nisnFeedback">Harus terdiri dari tepat 10 angka.</div></div>
        <div class="col-md-6"><label for="tempat_lahir" class="form-label">Tempat lahir <span class="required-star">*</span></label><input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" maxlength="50" required placeholder="Contoh: Ponorogo" value="<?= h($old['tempat_lahir'] ?? '') ?>"></div>
        <div class="col-md-6"><label for="tanggal_lahir" class="form-label">Tanggal lahir <span class="required-star">*</span></label><input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required max="<?= date('Y-m-d') ?>" value="<?= h($old['tanggal_lahir'] ?? '') ?>"></div>
        <div class="col-12"><span class="form-label d-block">Jenis kelamin <span class="required-star">*</span></span><div class="gender-options"><label class="choice-card"><input type="radio" name="jenis_kelamin" value="Laki-laki" required <?= (($old['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'checked' : '' ?>><span class="choice-radio"></span><span><b>Laki-laki</b><small>Jenis kelamin</small></span></label><label class="choice-card"><input type="radio" name="jenis_kelamin" value="Perempuan" required <?= (($old['jenis_kelamin'] ?? '') === 'Perempuan') ? 'checked' : '' ?>><span class="choice-radio"></span><span><b>Perempuan</b><small>Jenis kelamin</small></span></label></div></div>
        <div class="col-12"><label for="alamat" class="form-label">Alamat lengkap <span class="required-star">*</span></label><textarea class="form-control" id="alamat" name="alamat" rows="3" maxlength="1000" required placeholder="Nama jalan, desa/kelurahan, kecamatan, kabupaten"><?= h($old['alamat'] ?? '') ?></textarea></div>
      </div>
    </section>
    <section class="form-card"><div class="form-card-heading"><span class="step-number">02</span><div><h2>Informasi sekolah dan pilihan</h2><p>Asal sekolah, kontak, dan program keahlian</p></div></div>
      <div class="row g-3">
        <div class="col-md-6"><label for="asal_sekolah" class="form-label">Asal sekolah <span class="required-star">*</span></label><input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" maxlength="100" required placeholder="Nama SMP/MTs asal" value="<?= h($old['asal_sekolah'] ?? '') ?>"></div>
        <div class="col-md-6"><label for="no_hp" class="form-label">Nomor HP <span class="required-star">*</span></label><input type="tel" class="form-control" id="no_hp" name="no_hp" inputmode="numeric" maxlength="15" minlength="8" pattern="[0-9]{8,15}" required placeholder="Contoh: 081234567890" value="<?= h($old['no_hp'] ?? '') ?>"><div class="form-hint">Masukkan 8–15 angka tanpa spasi atau tanda baca.</div></div>
        <div class="col-md-7"><label for="jurusan" class="form-label">Pilihan jurusan <span class="required-star">*</span></label><select class="form-select" id="jurusan" name="jurusan" required><option value="">Pilih program keahlian</option><?php foreach ($jurusanOptions as $code => $name): ?><option value="<?= h($code) ?>" <?= $selectedJurusan === $code ? 'selected' : '' ?>><?= h($code) ?> - <?= h($name) ?></option><?php endforeach; ?></select><div class="major-preview-wrap"><img class="major-preview-icon" id="majorPreviewIcon" alt="" hidden><div class="major-preview" id="majorPreview">Pilihan jurusan akan ditampilkan di sini.</div></div></div>
      </div>
    </section>
    <div class="form-submit-row"><p><span class="required-star">*</span> Pastikan data sesuai dokumen identitas.</p><button type="submit" class="btn btn-primary btn-lg" id="reviewButton">Periksa &amp; Konfirmasi <span>→</span></button></div>
  </form>
  <div class="privacy-note"><span>i</span><p>Data pendaftaran akan diproses oleh aplikasi dan disimpan ke database MySQL setelah Anda menyetujui ringkasan pendaftaran.</p></div>
</div></main>

<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationTitle" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content confirmation-content">
  <div class="modal-header"><div><span class="eyebrow eyebrow-dark">LANGKAH TERAKHIR</span><h2 class="modal-title" id="confirmationTitle">Periksa data pendaftaran</h2><p class="modal-subtitle">Pastikan seluruh informasi sudah benar sebelum dikirim.</p></div><button type="button" class="btn-close" id="closeModalButton" aria-label="Tutup"></button></div>
  <div class="modal-body"><div class="summary-grid" id="summaryGrid"></div><div class="summary-warning">Pastikan NISN dan nomor HP sudah benar. Data yang dikirim akan disimpan ke database pendaftaran.</div></div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" id="editButton">Kembali perbaiki</button><button type="button" class="btn btn-primary" id="confirmButton">Ya, kirim pendaftaran <span>→</span></button></div>
 </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
