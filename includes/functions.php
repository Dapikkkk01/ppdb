<?php
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function jurusan_options(): array {
    return [
        'RPL' => 'Rekayasa Perangkat Lunak',
        'TKJ' => 'Teknik Komputer dan Jaringan',
        'DKV' => 'Desain Komunikasi Visual',
        'TSM' => 'Teknik Sepeda Motor',
        'TKR' => 'Teknik Kendaraan Ringan',
        'TAB' => 'Teknik Alat Berat',
        'TPL' => 'Teknik Pengelasan',
        'TPM' => 'Teknik Permesinan',
        'TBKR' => 'Teknik Body Kendaraan Ringan',
    ];
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
