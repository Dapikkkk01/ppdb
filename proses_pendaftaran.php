<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/admin_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$token = (string)($_POST['csrf_token'] ?? '');
if (!hash_equals(csrf_token(), $token)) {
    $_SESSION['form_errors'] = ['Sesi formulir tidak valid atau telah berakhir. Silakan isi kembali formulir.'];
    header('Location: form.php');
    exit;
}

$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = [];
foreach ($fields as $field) $data[$field] = trim((string)($_POST[$field] ?? ''));
$errors = [];

if ($data['nama_lengkap'] === '' || mb_strlen($data['nama_lengkap']) > 100) $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
if (!preg_match('/^[0-9]{10}$/', $data['nisn'])) $errors[] = 'NISN harus terdiri dari tepat 10 digit angka.';
if ($data['tempat_lahir'] === '' || mb_strlen($data['tempat_lahir']) > 50) $errors[] = 'Tempat lahir wajib diisi (maksimal 50 karakter).';
$date = DateTime::createFromFormat('!Y-m-d', $data['tanggal_lahir']);
$dateErrors = DateTime::getLastErrors();
if (!$date || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) || $date->format('Y-m-d') !== $data['tanggal_lahir'] || $date > new DateTime('today')) $errors[] = 'Tanggal lahir wajib diisi dengan tanggal yang valid dan tidak di masa depan.';
if (!in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = 'Jenis kelamin wajib dipilih.';
if ($data['alamat'] === '' || mb_strlen($data['alamat']) > 1000) $errors[] = 'Alamat wajib diisi (maksimal 1.000 karakter).';
if ($data['asal_sekolah'] === '' || mb_strlen($data['asal_sekolah']) > 100) $errors[] = 'Asal sekolah wajib diisi (maksimal 100 karakter).';
if (!preg_match('/^[0-9]{8,15}$/', $data['no_hp'])) $errors[] = 'Nomor HP harus berisi 8 sampai 15 digit angka tanpa spasi atau tanda baca.';
if (!array_key_exists($data['jurusan'], jurusan_options())) $errors[] = 'Pilihan jurusan harus dipilih dari program keahlian yang tersedia.';

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_input'] = $data;
    header('Location: form.php');
    exit;
}

try {
    $pdo = db_connection();
    $check = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
    $check->execute(['nisn' => $data['nisn']]);
    if ($check->fetch()) {
        $_SESSION['form_errors'] = ['NISN tersebut sudah terdaftar. Gunakan NISN yang benar dan belum pernah didaftarkan.'];
        $_SESSION['old_input'] = $data;
        header('Location: form.php');
        exit;
    }

    $pdo->beginTransaction();
    $sql = 'INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $registrationId = (int)$pdo->lastInsertId();
    $notification = $pdo->prepare('INSERT INTO admin_notifications (pendaftaran_id) VALUES (:id)');
    $notification->execute(['id' => $registrationId]);
    $pdo->commit();

    try {
        admin_notify_new_registration($pdo, $registrationId);
    } catch (PDOException $notificationError) {
        error_log('PPDB notification update error: ' . $notificationError->getMessage());
    }

    $_SESSION['registration_result'] = [
        'id' => $registrationId,
        'nama_lengkap' => $data['nama_lengkap'],
        'nisn' => $data['nisn'],
        'jurusan' => $data['jurusan'],
        'nama_jurusan' => jurusan_options()[$data['jurusan']],
        'tanggal_daftar' => date('d-m-Y H:i:s')
    ];
    header('Location: hasil.php');
    exit;
} catch (PDOException $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
    // Proteksi tambahan jika dua permintaan dengan NISN sama masuk bersamaan.
    if ($e->getCode() === '23000') {
        $_SESSION['form_errors'] = ['NISN tersebut sudah terdaftar. Pendaftaran dengan NISN yang sama tidak dapat diproses.'];
        $_SESSION['old_input'] = $data;
        header('Location: form.php');
        exit;
    }
    error_log('PPDB database error: ' . $e->getMessage());
    $_SESSION['form_errors'] = ['Data belum dapat disimpan karena koneksi atau database bermasalah. Periksa konfigurasi MySQL dan coba kembali.'];
    $_SESSION['old_input'] = $data;
    header('Location: form.php');
    exit;
}
