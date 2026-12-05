<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
$clientAddress = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($clientAddress, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Setup awal akun admin hanya dapat dilakukan dari localhost.');
}
$pdo = db_connection();
if ($pdo->query('SELECT id FROM admin_users LIMIT 1')->fetch()) {
    header('Location: login.php');
    exit;
}

$errors = [];
$username = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(admin_request_string($_POST, 'username'));
    $email = trim(admin_request_string($_POST, 'email'));
    $password = admin_request_string($_POST, 'password');
    $passwordConfirm = admin_request_string($_POST, 'password_confirm');
    if (!hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) $errors[] = 'Sesi tidak valid. Muat ulang halaman dan coba kembali.';
    if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) $errors[] = 'Username harus 3–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) $errors[] = 'Masukkan alamat email admin yang valid.';
    if (strlen($password) < 12 || strlen($password) > 72) $errors[] = 'Password harus terdiri dari 12–72 karakter.';
    if ($password !== $passwordConfirm) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO admin_users (id, username, email, password_hash) VALUES (1, :username, :email, :password_hash)');
            $stmt->execute(['username' => $username, 'email' => $email, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
            admin_set_flash('Akun admin berhasil dibuat. Silakan masuk.');
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            $errors[] = 'Akun admin pertama sudah dibuat. Silakan masuk.';
        }
    }
}

$pageTitle = 'Setup Admin - PPDB';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel mx-auto" style="max-width:560px">
 <div class="admin-title"><span class="eyebrow eyebrow-dark">SETUP AWAL</span><h1>Buat akun admin</h1><p>Halaman setup ini otomatis terkunci setelah akun admin pertama berhasil dibuat.</p></div>
 <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
 <form method="post">
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
  <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" required maxlength="50" autocomplete="username" value="<?= h($username) ?>"></div>
  <div class="mb-3"><label class="form-label" for="email">Email notifikasi admin</label><input class="form-control" type="email" id="email" name="email" required maxlength="254" autocomplete="email" value="<?= h($email) ?>"></div>
  <div class="mb-3"><label class="form-label" for="password">Password (minimal 12 karakter)</label><input class="form-control" type="password" id="password" name="password" required minlength="12" maxlength="72" autocomplete="new-password"></div>
  <div class="mb-3"><label class="form-label" for="password_confirm">Ulangi password</label><input class="form-control" type="password" id="password_confirm" name="password_confirm" required minlength="12" maxlength="72" autocomplete="new-password"></div>
  <button class="btn btn-primary" type="submit">Buat akun admin</button>
 </form>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
