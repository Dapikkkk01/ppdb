<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
$pdo = db_connection();
if (!$pdo->query('SELECT id FROM admin_users LIMIT 1')->fetch()) {
    header('Location: setup.php');
    exit;
}
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(admin_request_string($_POST, 'username'));
    $password = admin_request_string($_POST, 'password');
    if (!hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) {
        $error = 'Sesi login tidak valid. Muat ulang halaman dan coba kembali.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = :username AND id = 1 LIMIT 1');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}

$pageTitle = 'Login Admin - PPDB';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel mx-auto" style="max-width:440px">
 <div class="admin-title"><span class="eyebrow eyebrow-dark">AREA PANITIA</span><h1>Login admin</h1><p>Masuk untuk mengelola pendaftaran PPDB.</p></div>
 <?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
 <form method="post">
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
  <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" required autocomplete="username" value="<?= h($username) ?>"></div>
  <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
  <button class="btn btn-primary" type="submit">Masuk</button>
 </form>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
