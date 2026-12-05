<?php
$flashMessage = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
$unreadNotifications = 0;
if (!empty($_SESSION['admin_id'])) {
    $unreadNotifications = (int)db_connection()->query('SELECT COUNT(*) FROM admin_notifications WHERE is_read = 0')->fetchColumn();
}
?>
<!doctype html>
<html lang="id">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
 <title><?= h($pageTitle ?? 'Admin PPDB') ?></title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="../assets/css/style.css" rel="stylesheet">
 <link href="../assets/css/admin.css" rel="stylesheet">
 <link href="../assets/css/branding.css" rel="stylesheet">
</head>
<body class="admin-body">
<header class="admin-header"><div class="container admin-nav">
 <a class="brand admin-brand" href="index.php"><img class="brand-logo" src="../assets/images/logo-sterida.png" alt="Logo STERIDA SMK PGRI 2 Ponorogo"><span class="brand-text"><b>PPDB ADMIN</b><small>SMK PGRI 2 PONOROGO</small></span></a>
 <?php if (!empty($_SESSION['admin_id'])): ?>
 <nav class="admin-links"><a href="index.php">Dashboard</a><a href="pendaftar.php">Pendaftar</a><a href="notifikasi.php">Notifikasi<?php if (!empty($unreadNotifications)): ?> <span class="admin-badge"><?= (int)$unreadNotifications ?></span><?php endif; ?></a><a href="laporan.php">Laporan</a>
 <form action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button class="btn btn-sm btn-outline-secondary" type="submit">Keluar</button></form></nav>
 <?php endif; ?>
</div></header>
<main class="container admin-main">
 <?php if (!empty($flashMessage)): ?><div class="alert alert-info"><?= h($flashMessage) ?></div><?php endif; ?>
