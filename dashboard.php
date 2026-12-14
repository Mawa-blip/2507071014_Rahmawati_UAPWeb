<?php
require __DIR__ . '/koneksi.php';
wajibLogin();

$stat = ambilStatistik(); 
$judul_halaman = 'Dashboard';
$halaman_aktif = 'dashboard';
require __DIR__ . '/partials/header.php';
?>
<main class="konten">
    <section class="hero">
        <div class="banner">
            <h2>SEMINAR &amp; WORKSHOP</h2>
            <p>Ilmu Komputer Unila</p>
        </div>
        <div class="hero-teks">
            <h1>Halo, <?= e($_SESSION['nama']) ?></h1>
            <p>Rangkaian seminar dan workshop teknologi <?= e(PENYELENGGARA) ?>. Baca <a href="#aturan-acara">ketentuan acara</a> sebelum mencatat peserta.</p>
            <a class="btn btn-utama" href="tambah.php">Catat peserta baru</a>
        </div>
    </section>

    <section class="grid-kartu" aria-label="Ringkasan pendaftaran">
        <article class="card">
            <span class="badge">Total</span>
            <h3>Peserta terdaftar</h3>
            <p class="angka"><?= $stat['total_peserta'] ?></p>
        </article>
        <article class="card">
            <span class="badge badge-amber">Tiket</span>
            <h3>Tiket terjual</h3>
            <p class="angka"><?= $stat['total_tiket'] ?></p>
        </article>
        <article class="card">
            <span class="badge badge-teal">Mahasiswa</span>
            <h3>Peserta mahasiswa</h3>
            <p class="angka"><?= $stat['mahasiswa'] ?></p>
        </article>
        <article class="card">
            <span class="badge badge-abu">Umum</span>
            <h3>Peserta umum</h3>
            <p class="angka"><?= $stat['umum'] ?></p>
        </article>
    </section>

    <section class="info-acara">
        <aside class="kotak-ketentuan" id="aturan-acara">
            <h2>Ketentuan acara</h2>
            <ul>
                <li>Peserta wajib membawa kode tiket.</li>
                <li>Registrasi ulang dibuka 30 menit sebelum sesi.</li>
                <li>Tiket tidak dapat dipindahtangankan.</li>
            </ul>
        </aside>

        <article>
            <h2>Alur registrasi ulang peserta</h2>
            <ol class="daftar">
                <li>Peserta datang ke meja registrasi.</li>
                <li>Panitia memeriksa kode tiket dan identitas.</li>
                <li>Peserta menandatangani daftar hadir.</li>
                <li>Peserta menerima name tag dan fasilitas.</li>
            </ol>

            <h2>Daftar sesi workshop</h2>
            <ul class="daftar">
                <?php foreach (DAFTAR_SESI as $sesi): ?>
                    <li><?= e($sesi) ?></li>
                <?php endforeach; ?>
            </ul>
        </article>
    </section>

    <section class="rundown">
        <h2>Rundown acara</h2>
        <div class="tabel-wrap">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th rowspan="2">Hari</th>
                        <th colspan="2">Sesi Kegiatan</th>
                        <th rowspan="2">Lokasi</th>
                    </tr>
                    <tr>
                        <th>Sesi Pagi</th>
                        <th>Sesi Siang</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hari ke-1</td>
                        <td>Seminar Nasional AI</td>
                        <td>Workshop Web Modern</td>
                        <td>Aula Gedung G</td>
                    </tr>
                    <tr>
                        <td>Hari ke-2</td>
                        <td>Workshop Keamanan Siber</td>
                        <td>Kompetisi UI/UX</td>
                        <td>Lab Komputer 1 &amp; 2</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai.</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
