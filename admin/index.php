<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$pdo = db_connection();
$stats = $pdo->query("SELECT COUNT(*) AS total,
    SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
    SUM(CASE WHEN status = 'Diterima' THEN 1 ELSE 0 END) AS diterima,
    SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) AS ditolak,
    SUM(CASE WHEN verified_at IS NOT NULL THEN 1 ELSE 0 END) AS terverifikasi
    FROM pendaftaran")->fetch();
$byMajor = $pdo->query('SELECT jurusan, COUNT(*) AS total FROM pendaftaran GROUP BY jurusan ORDER BY total DESC, jurusan')->fetchAll();
$recent = $pdo->query('SELECT n.id, n.is_read, n.email_status, n.email_error, n.created_at, p.id AS pendaftaran_id, p.nama_lengkap, p.jurusan
    FROM admin_notifications n JOIN pendaftaran p ON p.id = n.pendaftaran_id
    ORDER BY n.created_at DESC LIMIT 6')->fetchAll();
$pageTitle = 'Dashboard Admin - PPDB';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-title"><span class="eyebrow eyebrow-dark">PANEL ADMIN</span><h1>Dashboard</h1><p>Selamat datang, <?= h($_SESSION['admin_username'] ?? 'Admin') ?>. Ringkasan pendaftaran PPDB.</p></div>
<div class="row g-3 mb-4">
 <?php foreach (['total' => 'Jumlah pendaftar', 'menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'terverifikasi' => 'Terverifikasi'] as $key => $label): ?>
 <div class="col-6 col-lg"><div class="admin-stat"><small><?= h($label) ?></small><strong><?= (int)($stats[$key] ?? 0) ?></strong></div></div>
 <?php endforeach; ?>
</div>
<div class="row g-3">
 <div class="col-lg-5"><section class="admin-panel h-100"><h2>Pendaftar per jurusan</h2>
  <?php if (!$byMajor): ?><p class="text-muted small">Belum ada pendaftar.</p><?php else: ?><div class="table-responsive"><table class="table admin-table"><thead><tr><th>Jurusan</th><th>Jumlah</th><th></th></tr></thead><tbody>
   <?php foreach ($byMajor as $major): ?><tr><td><?= h($major['jurusan']) ?> - <?= h(jurusan_options()[$major['jurusan']] ?? $major['jurusan']) ?></td><td><?= (int)$major['total'] ?></td><td><a href="pendaftar.php?jurusan=<?= h(rawurlencode($major['jurusan'])) ?>">Lihat</a></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>
 </section></div>
 <div class="col-lg-7"><section class="admin-panel h-100"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="mb-0">Pemberitahuan terbaru</h2><a href="notifikasi.php">Lihat semua</a></div>
  <?php if (!$recent): ?><p class="text-muted small">Belum ada pendaftaran baru.</p><?php else: ?>
   <?php foreach ($recent as $item): ?><div class="admin-notice"><div><a href="detail.php?id=<?= (int)$item['pendaftaran_id'] ?>"><strong><?= h($item['nama_lengkap']) ?></strong></a> mendaftar di <?= h($item['jurusan']) ?> <small>· <?= h($item['created_at']) ?></small></div><small>Email: <?= h($item['email_status']) ?><?= $item['email_error'] ? ' — ' . h($item['email_error']) : '' ?></small></div><?php endforeach; ?>
  <?php endif; ?>
 </section></div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
