<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('ID pendaftar tidak valid.');
}
$pdo = db_connection();
$stmt = $pdo->prepare('SELECT p.*, a.username AS verifier_name FROM pendaftaran p LEFT JOIN admin_users a ON a.id = p.verified_by WHERE p.id = :id');
$stmt->execute(['id' => $id]);
$applicant = $stmt->fetch();
if (!$applicant) {
    http_response_code(404);
    exit('Data pendaftar tidak ditemukan.');
}
$pageTitle = 'Detail Pendaftar - PPDB Admin';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-title"><span class="eyebrow eyebrow-dark">DETAIL PENDAFTAR</span><h1><?= h($applicant['nama_lengkap']) ?></h1><p>Nomor data #<?= (int)$applicant['id'] ?> · NISN <?= h($applicant['nisn']) ?></p></div>
<section class="admin-panel">
 <div class="admin-detail-grid">
  <?php foreach ([
   'Tempat, tanggal lahir' => $applicant['tempat_lahir'] . ', ' . $applicant['tanggal_lahir'],
   'Jenis kelamin' => $applicant['jenis_kelamin'],
   'Alamat' => $applicant['alamat'],
   'Asal sekolah' => $applicant['asal_sekolah'],
   'Nomor HP' => $applicant['no_hp'],
   'Jurusan' => $applicant['jurusan'] . ' - ' . (jurusan_options()[$applicant['jurusan']] ?? $applicant['jurusan']),
   'Status' => $applicant['status'],
   'Tanggal daftar' => $applicant['tanggal_daftar'],
   'Verifikasi' => $applicant['verified_at'] ? 'Terverifikasi oleh ' . ($applicant['verifier_name'] ?? 'Admin') . ' pada ' . $applicant['verified_at'] : 'Belum diverifikasi',
  ] as $label => $value): ?><div><small><?= h($label) ?></small><strong><?= h($value) ?></strong></div><?php endforeach; ?>
 </div>
 <div class="admin-actions mt-4">
  <a class="btn btn-primary btn-sm" href="edit.php?id=<?= (int)$id ?>">Edit data</a>
  <form method="post" action="aksi_pendaftar.php"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><input type="hidden" name="action" value="verify"><button class="btn btn-success btn-sm" type="submit" <?= $applicant['verified_at'] ? 'disabled' : '' ?>><?= $applicant['verified_at'] ? 'Sudah diverifikasi' : 'Verifikasi data' ?></button></form>
  <form method="post" action="aksi_pendaftar.php" class="d-flex gap-2"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><input type="hidden" name="action" value="status"><select class="form-select form-select-sm" name="status" aria-label="Status pendaftaran"><?php foreach (admin_statuses() as $status): ?><option value="<?= h($status) ?>" <?= $applicant['status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option><?php endforeach; ?></select><button class="btn btn-outline-primary btn-sm" type="submit">Simpan status</button></form>
  <form method="post" action="aksi_pendaftar.php" onsubmit="return confirm('Hapus data pendaftar ini secara permanen?')"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-outline-danger btn-sm" type="submit">Hapus data</button></form>
  <a class="btn btn-outline-secondary btn-sm" href="pendaftar.php">Kembali ke daftar</a>
 </div>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
