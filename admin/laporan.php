<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$pdo = db_connection();
$filters = admin_registration_filters();
$stmt = $pdo->prepare('SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, status, verified_at, tanggal_daftar FROM pendaftaran' . $filters['where'] . ' ORDER BY tanggal_daftar DESC, id DESC');
$stmt->execute($filters['params']);
$rows = $stmt->fetchAll();
$pageTitle = 'Laporan Pendaftar - PPDB Admin';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="report-heading"><div><span class="eyebrow eyebrow-dark">LAPORAN PPDB</span><h1>Data pendaftar</h1><p class="text-muted small mb-0"><?= count($rows) ?> data sesuai filter</p></div><div class="admin-actions no-print"><a class="btn btn-outline-success btn-sm" href="ekspor_csv.php?<?= h(http_build_query($filters['values'])) ?>">Unduh Excel (CSV)</a><button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Cetak / Simpan PDF</button></div></div>
<section class="admin-panel">
 <form class="admin-filters no-print mb-4" method="get">
  <div class="filter-search"><label for="q">Pencarian</label><input class="form-control form-control-sm" id="q" name="q" placeholder="Nama, NISN, sekolah, atau HP" value="<?= h($filters['values']['q']) ?>"></div>
  <div><label for="jurusan">Jurusan</label><select class="form-select form-select-sm" id="jurusan" name="jurusan"><option value="">Semua jurusan</option><?php foreach (jurusan_options() as $code => $name): ?><option value="<?= h($code) ?>" <?= $filters['values']['jurusan'] === $code ? 'selected' : '' ?>><?= h($code) ?> - <?= h($name) ?></option><?php endforeach; ?></select></div>
  <div><label for="status">Status</label><select class="form-select form-select-sm" id="status" name="status"><option value="">Semua status</option><?php foreach (admin_statuses() as $status): ?><option value="<?= h($status) ?>" <?= $filters['values']['status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option><?php endforeach; ?></select></div>
  <div><label for="tanggal_dari">Dari tanggal</label><input class="form-control form-control-sm" type="date" id="tanggal_dari" name="tanggal_dari" value="<?= h($filters['values']['tanggal_dari']) ?>"></div>
  <div><label for="tanggal_sampai">Sampai tanggal</label><input class="form-control form-control-sm" type="date" id="tanggal_sampai" name="tanggal_sampai" value="<?= h($filters['values']['tanggal_sampai']) ?>"></div>
  <button class="btn btn-primary btn-sm" type="submit">Filter</button>
 </form>
 <div class="table-responsive"><table class="report-table"><thead><tr><th>ID</th><th>Nama</th><th>NISN</th><th>Tempat, tgl lahir</th><th>Gender</th><th>Alamat</th><th>Asal sekolah</th><th>HP</th><th>Jurusan</th><th>Status</th><th>Verifikasi</th><th>Tanggal daftar</th></tr></thead><tbody>
  <?php if (!$rows): ?><tr><td colspan="12">Tidak ada data.</td></tr><?php endif; ?>
  <?php foreach ($rows as $row): ?><tr><td><?= (int)$row['id'] ?></td><td><?= h($row['nama_lengkap']) ?></td><td><?= h($row['nisn']) ?></td><td><?= h($row['tempat_lahir']) ?>, <?= h($row['tanggal_lahir']) ?></td><td><?= h($row['jenis_kelamin']) ?></td><td><?= h($row['alamat']) ?></td><td><?= h($row['asal_sekolah']) ?></td><td><?= h($row['no_hp']) ?></td><td><?= h($row['jurusan']) ?> - <?= h(jurusan_options()[$row['jurusan']] ?? $row['jurusan']) ?></td><td><?= h($row['status']) ?></td><td><?= h($row['verified_at'] ?: 'Belum') ?></td><td><?= h($row['tanggal_daftar']) ?></td></tr><?php endforeach; ?>
 </tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
