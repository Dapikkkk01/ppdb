<?php
require_once __DIR__ . '/bootstrap.php';

function admin_require_login(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function admin_statuses(): array {
    return ['Menunggu', 'Diterima', 'Ditolak'];
}

function admin_request_string(array $source, string $key): string {
    $value = $source[$key] ?? '';
    return is_string($value) ? $value : '';
}

function admin_registration_filters(): array {
    $values = [
        'q' => trim(admin_request_string($_GET, 'q')),
        'jurusan' => admin_request_string($_GET, 'jurusan'),
        'status' => admin_request_string($_GET, 'status'),
        'tanggal_dari' => admin_request_string($_GET, 'tanggal_dari'),
        'tanggal_sampai' => admin_request_string($_GET, 'tanggal_sampai'),
    ];
    $values['q'] = function_exists('mb_substr') ? mb_substr($values['q'], 0, 100) : substr($values['q'], 0, 100);
    $where = [];
    $params = [];

    if ($values['q'] !== '') {
        $where[] = '(nama_lengkap LIKE :q_name OR nisn LIKE :q_nisn OR asal_sekolah LIKE :q_school OR no_hp LIKE :q_phone)';
        $params['q_name'] = '%' . $values['q'] . '%';
        $params['q_nisn'] = '%' . $values['q'] . '%';
        $params['q_school'] = '%' . $values['q'] . '%';
        $params['q_phone'] = '%' . $values['q'] . '%';
    }
    if (array_key_exists($values['jurusan'], jurusan_options())) {
        $where[] = 'jurusan = :jurusan';
        $params['jurusan'] = $values['jurusan'];
    } else {
        $values['jurusan'] = '';
    }
    if (in_array($values['status'], admin_statuses(), true)) {
        $where[] = 'status = :status';
        $params['status'] = $values['status'];
    } else {
        $values['status'] = '';
    }
    foreach (['tanggal_dari', 'tanggal_sampai'] as $dateField) {
        $date = DateTime::createFromFormat('!Y-m-d', $values[$dateField]);
        if ($date && $date->format('Y-m-d') === $values[$dateField]) {
            $where[] = ($dateField === 'tanggal_dari' ? 'DATE(tanggal_daftar) >= :' : 'DATE(tanggal_daftar) <= :') . $dateField;
            $params[$dateField] = $values[$dateField];
        } else {
            $values[$dateField] = '';
        }
    }

    return [
        'where' => $where ? ' WHERE ' . implode(' AND ', $where) : '',
        'params' => $params,
        'values' => $values,
    ];
}

function admin_set_flash(string $message): void {
    $_SESSION['admin_flash'] = $message;
}

function admin_notify_new_registration(PDO $pdo, int $registrationId): void {
    $adminQuery = $pdo->query('SELECT email FROM admin_users WHERE id = 1 LIMIT 1');
    $admin = $adminQuery->fetch();
    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (!is_file($autoload)) {
        $message = 'PHPMailer belum terpasang. Jalankan composer install.';
        $update = $pdo->prepare("UPDATE admin_notifications SET email_status = 'disabled', email_error = :error WHERE pendaftaran_id = :id");
        $update->execute(['error' => $message, 'id' => $registrationId]);
        error_log('PPDB email notification disabled: ' . $message);
        return;
    }
    require_once $autoload;
    $config = require __DIR__ . '/../config/mail.php';
    $config['password'] = preg_replace('/\s+/', '', (string)$config['password']);
    if (!$admin || !filter_var($admin['email'], FILTER_VALIDATE_EMAIL)) {
        $message = 'Akun admin atau alamat penerima email tidak tersedia.';
        $update = $pdo->prepare("UPDATE admin_notifications SET email_status = 'disabled', email_error = :error WHERE pendaftaran_id = :id");
        $update->execute(['error' => $message, 'id' => $registrationId]);
        error_log('PPDB email notification disabled: ' . $message);
        return;
    }
    if ($config['password'] === '' || $config['password'] === 'GANTI_DENGAN_APP_PASSWORD_GMAIL') {
        $message = 'App Password Gmail belum diatur di config/mail.local.php.';
        $update = $pdo->prepare("UPDATE admin_notifications SET email_status = 'disabled', email_error = :error WHERE pendaftaran_id = :id");
        $update->execute(['error' => $message, 'id' => $registrationId]);
        error_log('PPDB email notification disabled: Gmail SMTP password is not configured.');
        return;
    }
    if (!filter_var($config['username'], FILTER_VALIDATE_EMAIL) || !filter_var($config['from_email'], FILTER_VALIDATE_EMAIL) || !is_numeric($config['port']) || (int)$config['port'] < 1 || (int)$config['port'] > 65535) {
        $message = 'Konfigurasi SMTP tidak valid. Periksa config/mail.local.php.';
        $update = $pdo->prepare("UPDATE admin_notifications SET email_status = 'disabled', email_error = :error WHERE pendaftaran_id = :id");
        $update->execute(['error' => $message, 'id' => $registrationId]);
        error_log('PPDB email notification disabled: invalid SMTP configuration.');
        return;
    }

    $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mailer->isSMTP();
        $mailer->Host = (string)$config['host'];
        $mailer->SMTPAuth = true;
        $mailer->Username = (string)$config['username'];
        $mailer->Password = (string)$config['password'];
        $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port = (int)$config['port'];
        $mailer->CharSet = 'UTF-8';
        $mailer->setFrom((string)$config['from_email'], (string)$config['from_name']);
        $mailer->addAddress($admin['email']);
        $mailer->Subject = 'Pendaftaran PPDB baru';
        $mailer->Body = "Ada pendaftaran PPDB baru (nomor data: {$registrationId}). Silakan masuk ke dashboard admin untuk memeriksa data.";
        $mailer->send();
        $update = $pdo->prepare("UPDATE admin_notifications SET email_status = 'sent', email_error = NULL WHERE pendaftaran_id = :id");
        $update->execute(['id' => $registrationId]);
    } catch (\PHPMailer\PHPMailer\Exception $e) {
        $error = substr($mailer->ErrorInfo ?: $e->getMessage(), 0, 240);
        $update = $pdo->prepare("UPDATE admin_notifications SET email_status = 'failed', email_error = :error WHERE pendaftaran_id = :id");
        $update->execute(['error' => $error, 'id' => $registrationId]);
        error_log('PPDB SMTP notification failed for registration ' . $registrationId . ': ' . $error);
    }
}
