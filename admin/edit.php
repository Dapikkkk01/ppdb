<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
admin_require_login();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('ID pendaftar tidak valid.');
}
$pdo = db_connection();
$stmt = $pdo->prepare('SELECT * FROM pendaftaran WHERE id = :id');
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();
if (!$data) {
    http_response_code(404);
    exit('Data pendaftar tidak ditemukan.');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) $errors[] = 'Sesi tidak valid. Muat ulang halaman dan coba kembali.';
    foreach (['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'] as $field) {
        $data[$field] = trim(admin_request_string($_POST, $field));
    }
    if ($data['nama_lengkap'] === '' || mb_strlen($data['nama_lengkap']) > 100) $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    if (!preg_match('/^[0-9]{10}$/', $data['nisn'])) $errors[] = 'NISN harus tepat 10 digit.';
    if ($data['tempat_lahir'] === '' || mb_strlen($data['tempat_lahir']) > 50) $errors[] = 'Tempat lahir wajib diisi (maksimal 50 karakter).';
    $birthDate = DateTime::createFromFormat('!Y-m-d', $data['tanggal_lahir']);
    if (!$birthDate || $birthDate->format('Y-m-d') !== $data['tanggal_lahir'] || $birthDate > new DateTime('today')) $errors[] = 'Tanggal lahir tidak valid.';
    if (!in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = 'Jenis kelamin tidak valid.';
    if ($data['alamat'] === '' || mb_strlen($data['alamat']) > 1000) $errors[] = 'Alamat wajib diisi (maksimal 1.000 karakter).';
    if ($data['asal_sekolah'] === '' || mb_strlen($data['asal_sekolah']) > 100) $errors[] = 'Asal sekolah wajib diisi (maksimal 100 karakter).';
    if (!preg_match('/^[0-9]{8,15}$/', $data['no_hp'])) $errors[] = 'Nomor HP harus berisi 8–15 digit.';
    if (!array_key_exists($data['jurusan'], jurusan_options())) $errors[] = 'Jurusan tidak valid.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = :nisn AND id <> :id LIMIT 1');
        $check->execute(['nisn' => $data['nisn'], 'id' => $id]);
        if ($check->fetch()) $errors[] = 'NISN tersebut sudah digunakan pendaftar lain.';
    }
    if (!$errors) {
        try {
            $update = $pdo->prepare('UPDATE pendaftaran SET nama_lengkap=:nama_lengkap, nisn=:nisn, tempat_lahir=:tempat_lahir, tanggal_lahir=:tanggal_lahir, jenis_kelamin=:jenis_kelamin, alamat=:alamat, asal_sekolah=:asal_sekolah, no_hp=:no_hp, jurusan=:jurusan WHERE id=:id');
            $update->execute([
                'nama_lengkap' => $data['nama_lengkap'], 'nisn' => $data['nisn'],
                'tempat_lahir' => $data['tempat_lahir'], 'tanggal_lahir' => $data['tanggal_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'], 'alamat' => $data['alamat'],
                'asal_sekolah' => $data['asal_sekolah'], 'no_hp' => $data['no_hp'],
                'jurusan' => $data['jurusan'], 'id' => $id,
            ]);
            admin_set_flash('Data pendaftar berhasil diperbarui.');
            header('Location: detail.php?id=' . (int)$id);
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            $errors[] = 'NISN tersebut sudah digunakan pendaftar lain.';
        }
    }
}
$pageTitle = 'Edit Pendaftar - PPDB Admin';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-title"><span class="eyebrow eyebrow-dark">UBAH DATA</span><h1>Edit <?= h($data['nama_lengkap']) ?></h1></div>
<section class="admin-panel">
 <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
 <form method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
  <div class="row g-3">
   <div class="col-md-6"><label class="form-label" for="nama_lengkap">Nama lengkap</label><input class="form-control" id="nama_lengkap" name="nama_lengkap" required maxlength="100" value="<?= h($data['nama_lengkap']) ?>"></div>
   <div class="col-md-6"><label class="form-label" for="nisn">NISN</label><input class="form-control" id="nisn" name="nisn" required pattern="[0-9]{10}" maxlength="10" value="<?= h($data['nisn']) ?>"></div>
   <div class="col-md-6"><label class="form-label" for="tempat_lahir">Tempat lahir</label><input class="form-control" id="tempat_lahir" name="tempat_lahir" required maxlength="50" value="<?= h($data['tempat_lahir']) ?>"></div>
   <div class="col-md-6"><label class="form-label" for="tanggal_lahir">Tanggal lahir</label><input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" required max="<?= date('Y-m-d') ?>" value="<?= h($data['tanggal_lahir']) ?>"></div>
   <div class="col-md-6"><label class="form-label" for="jenis_kelamin">Jenis kelamin</label><select class="form-select" id="jenis_kelamin" name="jenis_kelamin"><?php foreach (['Laki-laki','Perempuan'] as $gender): ?><option value="<?= h($gender) ?>" <?= $data['jenis_kelamin'] === $gender ? 'selected' : '' ?>><?= h($gender) ?></option><?php endforeach; ?></select></div>
   <div class="col-md-6"><label class="form-label" for="asal_sekolah">Asal sekolah</label><input class="form-control" id="asal_sekolah" name="asal_sekolah" required maxlength="100" value="<?= h($data['asal_sekolah']) ?>"></div>
   <div class="col-md-6"><label class="form-label" for="no_hp">Nomor HP</label><input class="form-control" id="no_hp" name="no_hp" required pattern="[0-9]{8,15}" maxlength="15" value="<?= h($data['no_hp']) ?>"></div>
   <div class="col-md-6"><label class="form-label" for="jurusan">Jurusan</label><select class="form-select" id="jurusan" name="jurusan"><?php foreach (jurusan_options() as $code => $name): ?><option value="<?= h($code) ?>" <?= $data['jurusan'] === $code ? 'selected' : '' ?>><?= h($code) ?> - <?= h($name) ?></option><?php endforeach; ?></select></div>
   <div class="col-12"><label class="form-label" for="alamat">Alamat</label><textarea class="form-control" id="alamat" name="alamat" rows="3" required maxlength="1000"><?= h($data['alamat']) ?></textarea></div>
  </div>
  <div class="admin-actions mt-4"><button class="btn btn-primary" type="submit">Simpan perubahan</button><a class="btn btn-outline-secondary" href="detail.php?id=<?= (int)$id ?>">Batal</a></div>
 </form>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
