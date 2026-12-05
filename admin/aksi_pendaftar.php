<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) {
    http_response_code(400);
    exit('Permintaan tidak valid.');
}
$id = filter_var(admin_request_string($_POST, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$action = admin_request_string($_POST, 'action');
if (!$id || !in_array($action, ['verify','status','delete'], true)) {
    http_response_code(400);
    exit('Aksi atau ID pendaftar tidak valid.');
}
$pdo = db_connection();
if ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM pendaftaran WHERE id = :id');
    $stmt->execute(['id' => $id]);
    admin_set_flash($stmt->rowCount() ? 'Data pendaftar berhasil dihapus.' : 'Data pendaftar sudah tidak tersedia.');
    header('Location: pendaftar.php');
    exit;
}
if ($action === 'verify') {
    $stmt = $pdo->prepare('UPDATE pendaftaran SET verified_at = NOW(), verified_by = :admin WHERE id = :id AND verified_at IS NULL');
    $stmt->execute(['admin' => (int)$_SESSION['admin_id'], 'id' => $id]);
    admin_set_flash($stmt->rowCount() ? 'Pendaftaran berhasil diverifikasi.' : 'Data sudah diverifikasi atau tidak ditemukan.');
    header('Location: detail.php?id=' . (int)$id);
    exit;
}
$status = admin_request_string($_POST, 'status');
if (!in_array($status, admin_statuses(), true)) {
    http_response_code(400);
    exit('Status pendaftaran tidak valid.');
}
$stmt = $pdo->prepare('UPDATE pendaftaran SET status = :status WHERE id = :id');
$stmt->execute(['status' => $status, 'id' => $id]);
admin_set_flash($stmt->rowCount() ? 'Status pendaftaran berhasil diperbarui.' : 'Status tidak berubah atau data tidak ditemukan.');
header('Location: detail.php?id=' . (int)$id);
exit;
