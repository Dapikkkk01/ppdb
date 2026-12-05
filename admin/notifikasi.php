<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$pdo = db_connection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) {
        http_response_code(400);
        exit('Sesi notifikasi tidak valid.');
    }
    $pdo->exec('UPDATE admin_notifications SET is_read = 1, read_at = NOW() WHERE is_read = 0');
    admin_set_flash('Semua notifikasi telah ditandai sudah dibaca.');
    header('Location: notifikasi.php');
    exit;
}
$notifications = $pdo->query('SELECT n.id, n.is_read, n.email_status, n.email_error, n.created_at, p.id AS pendaftaran_id, p.nama_lengkap, p.nisn, p.jurusan
    FROM admin_notifications n JOIN pendaftaran p ON p.id = n.pendaftaran_id
    ORDER BY n.created_at DESC LIMIT 100')->fetchAll();
$pageTitle = 'Notifikasi - PPDB Admin';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-title"><span class="eyebrow eyebrow-dark">PEMBERITAHUAN</span><h1>Notifikasi pendaftar baru</h1><p>Menampilkan hingga 100 pemberitahuan terbaru. Email yang gagal dikirim ditandai untuk diperiksa.</p></div>
<div class="admin-panel">
 <form method="post" class="mb-3"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button class="btn btn-outline-primary btn-sm" type="submit">Tandai semua sudah dibaca</button></form>
 <?php if (!$notifications): ?><p class="text-muted">Belum ada notifikasi pendaftaran.</p><?php endif; ?>
 <?php foreach ($notifications as $item): ?><div class="admin-notice">
  <div class="d-flex justify-content-between gap-3"><div><a href="detail.php?id=<?= (int)$item['pendaftaran_id'] ?>"><strong><?= h($item['nama_lengkap']) ?></strong></a> mendaftar di <?= h($item['jurusan']) ?> <small>· <?= h($item['created_at']) ?></small></div><small><?= $item['is_read'] ? 'Dibaca' : 'Baru' ?></small></div>
  <div><small>NISN: <?= h($item['nisn']) ?> · Email: <?= h($item['email_status']) ?><?= $item['email_error'] ? ' — ' . h($item['email_error']) : '' ?></small></div>
  <?php if (in_array($item['email_status'], ['failed','disabled'], true)): ?><form method="post" action="retry_email.php" class="mt-2"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="btn btn-sm btn-outline-primary" type="submit">Coba kirim email lagi</button></form><?php endif; ?>
 </div><?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
