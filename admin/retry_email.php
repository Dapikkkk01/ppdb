<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) {
    http_response_code(400);
    exit('Permintaan kirim ulang tidak valid.');
}
$notificationId = filter_var(admin_request_string($_POST, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$notificationId) {
    http_response_code(400);
    exit('ID notifikasi tidak valid.');
}
$pdo = db_connection();
$stmt = $pdo->prepare("SELECT pendaftaran_id FROM admin_notifications WHERE id = :id AND email_status IN ('failed','disabled')");
$stmt->execute(['id' => $notificationId]);
$notification = $stmt->fetch();
if (!$notification) {
    http_response_code(404);
    exit('Notifikasi gagal tidak ditemukan atau sudah berhasil dikirim.');
}
admin_notify_new_registration($pdo, (int)$notification['pendaftaran_id']);
$status = $pdo->prepare('SELECT email_status FROM admin_notifications WHERE id = :id');
$status->execute(['id' => $notificationId]);
$emailStatus = $status->fetchColumn();
admin_set_flash($emailStatus === 'sent' ? 'Email notifikasi berhasil dikirim ulang.' : 'Email belum berhasil dikirim. Periksa konfigurasi SMTP dan status notifikasi.');
header('Location: notifikasi.php');
exit;
