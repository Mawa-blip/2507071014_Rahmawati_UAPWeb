<?php
require __DIR__ . '/koneksi.php';
wajibLogin();

$cari            = trim($_GET['cari'] ?? '');
$filter_instansi = $_GET['instansi'] ?? '';
$filter_jenis    = $_GET['jenis'] ?? '';
if (!in_array($filter_instansi, DAFTAR_INSTANSI, true)) { $filter_instansi = ''; }
if (!in_array($filter_jenis, JENIS_PESERTA, true))      { $filter_jenis = ''; }

$kondisi = [];
$tipe    = '';
$param   = [];

if ($cari !== '') {
    $kondisi[] = '(kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ?)';
    $like = '%' . $cari . '%';
    $tipe .= 'sss';
    array_push($param, $like, $like, $like);
}
if ($filter_instansi !== '') {
    $kondisi[] = 'instansi = ?';
    $tipe .= 's';
    $param[] = $filter_instansi;
}
if ($filter_jenis !== '') {
    $kondisi[] = 'jenis_peserta = ?';
    $tipe .= 's';
    $param[] = $filter_jenis;
}

$sql = 'SELECT * FROM peserta_event'
     . ($kondisi ? ' WHERE ' . implode(' AND ', $kondisi) : '')
     . ' ORDER BY id DESC';
$stmt = mysqli_prepare($koneksi, $sql);
if ($param) {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah_data = mysqli_num_rows($hasil);

$daftar_pesan = [
    'tambah' => 'Data peserta berhasil ditambahkan.',
    'edit'   => 'Data peserta berhasil diperbarui.',
    'hapus'  => 'Data peserta berhasil dihapus.',
];
$pesan = $daftar_pesan[$_GET['pesan'] ?? ''] ?? '';

$judul_halaman = 'Data Peserta';
$halaman_aktif = 'index';
require __DIR__ . '/partials/header.php';
?>
<main class="konten">
    <section>
        <h1>Data peserta event</h1>
        <?php if ($pesan): ?><div class="alert alert-sukses"><?= e($pesan) ?></div><?php endif; ?>

        <form action="index.php" method="GET" class="form-cari">
            <fieldset>
                <legend>Cari dan filter peserta</legend>
                <div class="baris-cari">
                    <div class="field">
                        <label for="cari">Kata kunci</label>
                        <input type="search" id="cari" name="cari" placeholder="Kode tiket, nama, atau instansi" value="<?= e($cari) ?>">
                    </div>
                    <div class="field">
                        <label for="instansi">Instansi</label>
                        <select id="instansi" name="instansi">
                            <option value="">Semua instansi</option>
                            <?php foreach (DAFTAR_INSTANSI as $opsi): ?>
                                <option value="<?= e($opsi) ?>" <?= $filter_instansi === $opsi ? 'selected' : '' ?>><?= e($opsi) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="jenis">Jenis peserta</label>
                        <select id="jenis" name="jenis">
                            <option value="">Semua jenis</option>
                            <?php foreach (JENIS_PESERTA as $opsi): ?>
                                <option value="<?= e($opsi) ?>" <?= $filter_jenis === $opsi ? 'selected' : '' ?>><?= e($opsi) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="aksi-cari">
                        <button type="submit" class="btn btn-utama">Terapkan</button>
                        <a href="index.php" class="btn btn-garis">Reset</a>
                    </div>
                </div>
            </fieldset>
        </form>
    </section>

    <section>
        <div class="bar-tabel">
            <p><?= $jumlah_data ?> peserta ditemukan</p>
            <a href="tambah.php" class="btn btn-utama">Tambah peserta</a>
        </div>
        <div class="tabel-wrap">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th>No</th><th>Kode tiket</th><th>Nama peserta</th><th>Instansi</th>
                        <th>Tiket</th><th>Jenis</th><th>Fasilitas</th><th>Tanggal</th><th>Jam sesi</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= nomorUrut() ?></td>
                        <td><?= e($row['kode_tiket']) ?></td>
                        <td><?= e($row['nama_peserta']) ?></td>
                        <td><?= e($row['instansi']) ?></td>
                        <td><?= (int) $row['jumlah_tiket'] ?></td>
                        <td><span class="label <?= $row['jenis_peserta'] === 'Mahasiswa' ? 'label-teal' : 'label-abu' ?>"><?= e($row['jenis_peserta']) ?></span></td>
                        <td><?= e($row['fasilitas'] ?: '-') ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_daftar'])) ?></td>
                        <td><?= substr($row['jam_sesi'], 0, 5) ?></td>
                        <td class="kolom-aksi">
                            <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-garis btn-kecil">Edit</a>
                            <a href="hapus.php?id=<?= (int) $row['id'] ?>" class="btn btn-bahaya btn-kecil"
                               data-konfirmasi="Hapus peserta <?= e($row['nama_peserta']) ?>? Data tidak dapat dikembalikan.">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($jumlah_data === 0): ?>
                    <tr><td colspan="10" class="kosong">Belum ada peserta yang cocok. Ubah kata kunci atau tambahkan peserta baru.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php
mysqli_stmt_close($stmt);
require __DIR__ . '/partials/footer.php';
?>