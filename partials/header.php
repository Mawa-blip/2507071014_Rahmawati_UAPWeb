<?php
$judul_halaman = $judul_halaman ?? 'Beranda';
$halaman_aktif = $halaman_aktif ?? '';
$menu = [
    'dashboard' => ['dashboard.php', 'Dashboard'],
    'index'     => ['index.php', 'Data Peserta'],
    'tambah'    => ['tambah.php', 'Tambah Peserta'],
];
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
<body>
<header class="site-header" id="atas">
    <div class="header-inner">
        <a class="brand" href="<?= empty($_SESSION['user_id']) ? 'auth.php' : 'dashboard.php' ?>">
            <span><?= e(NAMA_EVENT) ?></span>
        </a>
        <?php if (!empty($_SESSION['user_id'])): ?>
        <nav class="nav-utama" aria-label="Navigasi utama">
            <?php foreach ($menu as $kunci => [$url, $label]): ?>
                <a href="<?= $url ?>" class="<?= $halaman_aktif === $kunci ? 'aktif' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
            <a href="logout.php" class="nav-keluar">Keluar</a>
        </nav>
        <?php endif; ?>
    </div>
</header>