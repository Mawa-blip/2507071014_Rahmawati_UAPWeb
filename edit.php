<?php
require __DIR__ . '/koneksi.php';
wajibLogin();

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'SELECT * FROM peserta_event WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$lama) {
    header('Location: index.php');
    exit;
}

$error = [];
$data = [
    'kode_tiket'     => $lama['kode_tiket'],
    'nama_peserta'   => $lama['nama_peserta'],
    'instansi'       => $lama['instansi'],
    'jumlah_tiket'   => (int) $lama['jumlah_tiket'],
    'jenis_peserta'  => $lama['jenis_peserta'],
    'fasilitas'      => $lama['fasilitas'] !== null && $lama['fasilitas'] !== '' ? explode(', ', $lama['fasilitas']) : [],
    'tanggal_daftar' => $lama['tanggal_daftar'],
    'jam_sesi'       => substr($lama['jam_sesi'], 0, 5),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['kode_tiket']     = trim($_POST['kode_tiket'] ?? '');
    $data['nama_peserta']   = trim($_POST['nama_peserta'] ?? '');
    $data['instansi']       = $_POST['instansi'] ?? '';
    $data['jumlah_tiket']   = (int) ($_POST['jumlah_tiket'] ?? 0);
    $data['jenis_peserta']  = $_POST['jenis_peserta'] ?? '';
    $data['tanggal_daftar'] = $_POST['tanggal_daftar'] ?? '';
    $data['jam_sesi']       = $_POST['jam_sesi'] ?? '';
    $data['fasilitas']      = (isset($_POST['fasilitas']) && is_array($_POST['fasilitas']))
                              ? array_values(array_intersect($_POST['fasilitas'], DAFTAR_FASILITAS)) : [];

    if ($data['kode_tiket'] === '' || $data['nama_peserta'] === '') {
        $error[] = 'Kode tiket dan nama peserta wajib diisi.';
    }
    if (mb_strlen($data['kode_tiket']) > 20) { $error[] = 'Kode tiket maksimal 20 karakter.'; }
    if (!in_array($data['instansi'], DAFTAR_INSTANSI, true)) { $error[] = 'Pilih instansi dari daftar.'; }
    if ($data['jumlah_tiket'] < 1) { $error[] = 'Jumlah tiket minimal 1.'; }
    if (!in_array($data['jenis_peserta'], JENIS_PESERTA, true)) { $error[] = 'Pilih jenis peserta.'; }
    $tgl = DateTime::createFromFormat('Y-m-d', $data['tanggal_daftar']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['tanggal_daftar']) { $error[] = 'Tanggal daftar tidak valid.'; }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $data['jam_sesi'])) { $error[] = 'Jam sesi tidak valid.'; }

    if (!$error) {
        $fasilitas = implode(', ', $data['fasilitas']);
        $stmt = mysqli_prepare($koneksi,
            'UPDATE peserta_event SET kode_tiket = ?, nama_peserta = ?, instansi = ?, jumlah_tiket = ?,
                    jenis_peserta = ?, fasilitas = ?, tanggal_daftar = ?, jam_sesi = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'sssissssi',
            $data['kode_tiket'], $data['nama_peserta'], $data['instansi'], $data['jumlah_tiket'],
            $data['jenis_peserta'], $fasilitas, $data['tanggal_daftar'], $data['jam_sesi'], $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: index.php?pesan=edit');
        exit;
    }
}

$judul_halaman = 'Edit Peserta';
$halaman_aktif = 'index';
require __DIR__ . '/partials/header.php';
?>
<main class="konten konten-sempit">
    <section>
        <h1>Edit peserta</h1>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php foreach ($error as $pesan): ?><p><?= e($pesan) ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <form action="edit.php?id=<?= (int) $id ?>" method="POST" class="card">
            <input type="hidden" name="nama_panitia" value="<?= e($_SESSION['nama']) ?>">

            <fieldset>
                <legend>Data peserta</legend>
                <div class="grid-form">
                    <div class="field">
                        <label for="kode_tiket">Kode tiket</label>
                        <input type="text" id="kode_tiket" name="kode_tiket" list="saran-kode" maxlength="20" value="<?= e($data['kode_tiket']) ?>" required>
                        <datalist id="saran-kode">
                            <?php foreach (SARAN_KODE_TIKET as $kode): ?><option value="<?= e($kode) ?>"><?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="field">
                        <label for="nama_peserta">Nama peserta</label>
                        <input type="text" id="nama_peserta" name="nama_peserta" maxlength="100" value="<?= e($data['nama_peserta']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="instansi">Instansi / asal kampus</label>
                        <select id="instansi" name="instansi" required>
                            <option value="">Pilih instansi</option>
                            <?php foreach (DAFTAR_INSTANSI as $opsi): ?>
                                <option value="<?= e($opsi) ?>" <?= $data['instansi'] === $opsi ? 'selected' : '' ?>><?= e($opsi) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="jumlah_tiket">Jumlah tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" value="<?= (int) $data['jumlah_tiket'] ?>" required>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Jenis peserta</legend>
                <div class="pilihan">
                    <?php foreach (JENIS_PESERTA as $jenis): ?>
                        <label class="pilihan-item">
                            <input type="radio" name="jenis_peserta" value="<?= e($jenis) ?>" <?= $data['jenis_peserta'] === $jenis ? 'checked' : '' ?> required>
                            <?= e($jenis) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Fasilitas tambahan</legend>
                <div class="pilihan">
                    <?php foreach (DAFTAR_FASILITAS as $fas): ?>
                        <label class="pilihan-item">
                            <input type="checkbox" name="fasilitas[]" value="<?= e($fas) ?>" <?= in_array($fas, $data['fasilitas'], true) ? 'checked' : '' ?>>
                            <?= e($fas) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Jadwal pendaftaran</legend>
                <div class="grid-form">
                    <div class="field">
                        <label for="tanggal_daftar">Tanggal daftar</label>
                        <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?= e($data['tanggal_daftar']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="jam_sesi">Jam sesi</label>
                        <input type="time" id="jam_sesi" name="jam_sesi" value="<?= e($data['jam_sesi']) ?>" required>
                    </div>
                </div>
            </fieldset>

            <div class="aksi-form">
                <button type="submit" class="btn btn-utama">Simpan perubahan</button>
                <a href="index.php" class="btn btn-garis">Batal</a>
            </div>
        </form>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
