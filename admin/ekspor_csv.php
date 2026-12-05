<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$filters = admin_registration_filters();
$stmt = db_connection()->prepare('SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, status, verified_at, tanggal_daftar FROM pendaftaran' . $filters['where'] . ' ORDER BY tanggal_daftar DESC, id DESC');
$stmt->execute($filters['params']);

function csv_safe_value($value): string {
    $value = (string)$value;
    if ($value !== '' && preg_match('/^[=+\-@\t\r]/', $value)) return "'" . $value;
    return $value;
}

$filename = 'laporan-ppdb-' . date('Ymd-His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
$output = fopen('php://output', 'w');
if ($output === false) {
    http_response_code(500);
    exit('Tidak dapat membuat file laporan.');
}
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, ['ID', 'Nama lengkap', 'NISN', 'Tempat lahir', 'Tanggal lahir', 'Jenis kelamin', 'Alamat', 'Asal sekolah', 'Nomor HP', 'Kode jurusan', 'Nama jurusan', 'Status', 'Waktu verifikasi', 'Tanggal daftar'], ';');
while ($row = $stmt->fetch()) {
    $values = [
        $row['id'], $row['nama_lengkap'], $row['nisn'], $row['tempat_lahir'],
        $row['tanggal_lahir'], $row['jenis_kelamin'], $row['alamat'],
        $row['asal_sekolah'], $row['no_hp'], $row['jurusan'],
        jurusan_options()[$row['jurusan']] ?? $row['jurusan'], $row['status'],
        $row['verified_at'], $row['tanggal_daftar'],
    ];
    fputcsv($output, array_map('csv_safe_value', $values), ';');
}
fclose($output);
