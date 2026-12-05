<?php
$config = [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'username' => 'dapikhabibii@gmail.com',
    'password' => '',
    'from_email' => 'dapikhabibii@gmail.com',
    'from_name' => 'PPDB SMK PGRI 2 Ponorogo',
];
$localConfigFile = __DIR__ . '/mail.local.php';
if (is_file($localConfigFile)) {
    $localConfig = require $localConfigFile;
    if (!is_array($localConfig)) throw new RuntimeException('config/mail.local.php harus mengembalikan array konfigurasi.');
    $config = array_replace($config, $localConfig);
}
foreach ([
    'host' => 'PPDB_SMTP_HOST',
    'port' => 'PPDB_SMTP_PORT',
    'username' => 'PPDB_SMTP_USERNAME',
    'password' => 'PPDB_SMTP_PASSWORD',
    'from_email' => 'PPDB_MAIL_FROM',
] as $key => $environmentKey) {
    $value = getenv($environmentKey);
    if ($value !== false && $value !== '') $config[$key] = $key === 'port' ? (int)$value : $value;
}
return $config;
