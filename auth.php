<?php
require __DIR__ . '/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$mode  = (($_GET['mode'] ?? 'login') === 'register') ? 'register' : 'login';
$error = [];
$sukses = '';
$nilai_nama = '';
$nilai_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi     = $_POST['aksi'] ?? '';
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($aksi === 'register') {
        $mode = 'register';
        $nilai_nama = $nama;
        $nilai_email = $email;

        if ($nama === '' || $email === '' || $password === '') {
            $error[] = 'Nama, email, dan password tidak boleh kosong.';
        }
        if ($nama !== '' && mb_strlen($nama) > 50) {
            $error[] = 'Nama maksimal 50 karakter.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error[] = 'Format email tidak valid.';
        }
        if ($password !== '' && strlen($password) < 6) {
            $error[] = 'Password minimal 6 karakter.';
        }

        if (!$error) {
            $cek = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE nama = ?');
            mysqli_stmt_bind_param($cek, 's', $nama);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);
            $sudah_ada = mysqli_stmt_num_rows($cek) > 0;
            mysqli_stmt_close($cek);

            if ($sudah_ada) {
                $error[] = 'Nama panitia sudah terdaftar, gunakan nama lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($koneksi, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hash);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $sukses = 'Registrasi berhasil. Silakan masuk dengan akun Anda.';
                $mode = 'login';
                $nilai_nama = $nama;
                $nilai_email = '';
            }
        }
    }

    if ($aksi === 'login') {
        $mode = 'login';
        $nilai_nama = $nama;

        if ($nama === '' || $password === '') {
            $error[] = 'Nama dan password tidak boleh kosong.';
        } elseif (strlen($password) < 6) {
            $error[] = 'Password minimal 6 karakter.';
        } else {
            $stmt = mysqli_prepare($koneksi, 'SELECT id, nama, email, password FROM users WHERE nama = ?');
            mysqli_stmt_bind_param($stmt, 's', $nama);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $user  = mysqli_fetch_assoc($hasil);
            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['email']   = $user['email'];
                header('Location: dashboard.php');
                exit;
            }
            $error[] = 'Nama atau password salah.';
        }
    }
}

$judul_halaman = $mode === 'register' ? 'Registrasi Panitia' : 'Login Panitia';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman) ?> | <?= e(NAMA_EVENT) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-auth">
<main class="auth-wrap">
    <section class="card auth-box">
        <header class="auth-kepala">
            <img src="assets/logo-himakom.png" alt="Logo SIM-EVENT" width="64" height="64">
            <h1><?= e(NAMA_EVENT) ?></h1>
            <p>Sistem pendaftaran peserta seminar dan workshop</p>
        </header>

        <?php if ($sukses): ?><div class="alert alert-sukses"><?= e($sukses) ?></div><?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php foreach ($error as $pesan): ?><p><?= e($pesan) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($mode === 'register'): ?>
        <form action="auth.php?mode=register" method="POST">
            <input type="hidden" name="aksi" value="register">
            <fieldset>
                <legend>Registrasi panitia</legend>
                <div class="field">
                    <label for="nama">Nama panitia</label>
                    <input type="text" id="nama" name="nama" maxlength="50" value="<?= e($nilai_nama) ?>" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="100" value="<?= e($nilai_email) ?>" required>
                </div>
                <div class="field">
                    <label for="password">Password (minimal 6 karakter)</label>
                    <input type="password" id="password" name="password" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-utama btn-penuh">Buat akun</button>
            </fieldset>
        </form>
        <p class="teks-alih">Sudah punya akun? <a href="auth.php?mode=login">Masuk</a></p>
        <?php else: ?>
        <form action="auth.php?mode=login" method="POST">
            <input type="hidden" name="aksi" value="login">
            <fieldset>
                <legend>Login panitia</legend>
                <div class="field">
                    <label for="nama">Nama panitia</label>
                    <input type="text" id="nama" name="nama" maxlength="50" value="<?= e($nilai_nama) ?>" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-utama btn-penuh">Masuk</button>
            </fieldset>
        </form>
        <p class="teks-alih">Belum punya akun? <a href="auth.php?mode=register">Daftar</a></p>
        <?php endif; ?>
    </section>
</main>
<script src="script.js"></script>
</body>
</html>