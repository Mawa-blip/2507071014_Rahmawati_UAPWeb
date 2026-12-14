<?php
require __DIR__ . '/koneksi.php';
wajibLogin();

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if ($id) {
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM peserta_event WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
header('Location: index.php?pesan=hapus');
exit;
