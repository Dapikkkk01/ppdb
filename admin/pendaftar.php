<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$pdo = db_connection();
$filters = admin_registration_filters();
$count = $pdo->prepare('SELECT COUNT(*) FROM pendaftaran' . $filters['where']);
$count->execute($filters['params']);
$total = (int)$count->fetchColumn();
$perPage = 25;
$pages = max(1, (int)ceil($total / $perPage));
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$page = min($page ?: 1, $pages);
$query = $pdo->prepare('SELECT id, nama_lengkap, nisn, asal_sekolah, jurusan, status, verified_at, tanggal_daftar FROM pendaftaran' . $filters['where'] . ' ORDER BY tanggal_daftar DESC, id DESC LIMIT :limit OFFSET :offset');
foreach ($filters['params'] as $key => $value) $query->bindValue(':' . $key, $value);
$query->bindValue(':limit', $perPage, PDO::PARAM_INT);
$query->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$query->execute();
$applicants = $query->fetchAll();
$pageTitle = 'Data Pendaftar - PPDB Admin';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-title"><span class="eyebrow eyebrow-dark">PENGELOLAAN DATA</span><h1>Seluruh pendaftar</h1><p>Cari, filter, tinjau, dan perbarui status pendaftar.</p></div>
<section class="admin-panel mb-3">
 <form class="admin-filters" method="get">
  <div class="filter-search"><label for="q">Pencarian</label><input class="form-control form-control-sm" id="q" name="q" placeholder="Nama, NISN, sekolah, atau HP" value="<?= h($filters['values']['q']) ?>"></div>
  <div><label for="jurusan">Jurusan</label><select class="form-select form-select-sm" id="jurusan" name="jurusan"><option value="">Semua jurusan</option><?php foreach (jurusan_options() as $code => $name): ?><option value="<?= h($code) ?>" <?= $filters['values']['jurusan'] === $code ? 'selected' : '' ?>><?= h($code) ?> - <?= h($name) ?></option><?php endforeach; ?></select></div>
  <div><label for="status">Status</label><select class="form-select form-select-sm" id="status" name="status"><option value="">Semua status</option><?php foreach (admin_statuses() as $status): ?><option value="<?= h($status) ?>" <?= $filters['values']['status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option><?php endforeach; ?></select></div>
  <div><label for="tanggal_dari">Dari tanggal</label><input class="form-control form-control-sm" type="date" id="tanggal_dari" name="tanggal_dari" value="<?= h($filters['values']['tanggal_dari']) ?>"></div>
  <div><label for="tanggal_sampai">Sampai tanggal</label><input class="form-control form-control-sm" type="date" id="tanggal_sampai" name="tanggal_sampai" value="<?= h($filters['values']['tanggal_sampai']) ?>"></div>
  <button class="btn btn-primary btn-sm" type="submit">Filter</button>
 </form>
</section>
<section class="admin-panel">
 <div class="table-responsive"><table class="table admin-table">
  <thead><tr><th>Nama / NISN</th><th>Asal sekolah</th><th>Jurusan</th><th>Status</th><th>Verifikasi</th><th>Tanggal daftar</th><th></th></tr></thead>
  <tbody><?php if (!$applicants): ?><tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data yang cocok.</td></tr><?php endif; ?>
   <?php foreach ($applicants as $applicant): ?><tr>
    <td><strong><?= h($applicant['nama_lengkap']) ?></strong><br><small><?= h($applicant['nisn']) ?></small></td>
    <td><?= h($applicant['asal_sekolah']) ?></td>
    <td><?= h($applicant['jurusan']) ?></td>
    <td><span class="admin-status status-<?= strtolower(h($applicant['status'])) ?>"><?= h($applicant['status']) ?></span></td>
    <td><?= $applicant['verified_at'] ? 'Terverifikasi' : 'Belum' ?></td>
    <td><?= h($applicant['tanggal_daftar']) ?></td>
    <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int)$applicant['id'] ?>">Detail</a></td>
   </tr><?php endforeach; ?>
  </tbody>
 </table></div>
 <div class="admin-pagination"><span><?= $total ?> data · Halaman <?= $page ?> dari <?= $pages ?></span><div class="admin-actions">
  <?php $queryValues = $filters['values']; ?>
  <?php if ($page > 1): $queryValues['page'] = $page - 1; ?><a class="btn btn-sm btn-outline-secondary" href="?<?= h(http_build_query($queryValues)) ?>">Sebelumnya</a><?php endif; ?>
  <?php if ($page < $pages): $queryValues['page'] = $page + 1; ?><a class="btn btn-sm btn-outline-secondary" href="?<?= h(http_build_query($queryValues)) ?>">Berikutnya</a><?php endif; ?>
 </div></div>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
