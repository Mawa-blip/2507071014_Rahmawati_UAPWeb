<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const NAMA_EVENT = 'SIM-EVENT';                     
define('PENYELENGGARA', 'Himpunan Mahasiswa Jurusan Ilmu Komputer'); 

const DAFTAR_INSTANSI = [
    'Universitas Lampung',
    'Institut Teknologi Sumatera',
    'Universitas Bandar Lampung',
    'Universitas Teknokrat Indonesia',
    'Politeknik Negeri Lampung',
    'Universitas Terbuka',
    'Umum / Lainnya',
];
const DAFTAR_SESI = [
    'Seminar Nasional AI',
    'Workshop Web Modern',
    'Workshop Keamanan Siber',
    'Kompetisi UI/UX',
];
const JENIS_PESERTA   = ['Mahasiswa', 'Umum'];
const DAFTAR_FASILITAS = ['Sertifikat Cetak', 'Modul Workshop', 'Makan Siang'];
const SARAN_KODE_TIKET = ['EVT-VIP-01', 'EVT-REG-02', 'EVT-WS-03', 'EVT-UIX-04'];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'db_uap_simevent';

try {
    $koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_nama);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database "' . $db_nama . '" sudah di-import dari database.sql.');
}

function nomorUrut(): int
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}


function ambilStatistik(): array
{
    global $koneksi;

    $hasil = ['total_peserta' => 0, 'total_tiket' => 0, 'mahasiswa' => 0, 'umum' => 0];
    $sql = "SELECT COUNT(*) AS total_peserta,
                   COALESCE(SUM(jumlah_tiket), 0) AS total_tiket,
                   COALESCE(SUM(jenis_peserta = 'Mahasiswa'), 0) AS mahasiswa,
                   COALESCE(SUM(jenis_peserta = 'Umum'), 0) AS umum
            FROM peserta_event";
    $query = mysqli_query($koneksi, $sql);
    if ($query) {
        $hasil = array_map('intval', mysqli_fetch_assoc($query));
    }
    return $hasil;
}

function wajibLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
}

function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
