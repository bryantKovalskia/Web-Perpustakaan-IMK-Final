<?php
session_start();

// =====================================================
// KONFIGURASI DASAR - SESUAIKAN DENGAN SERVER ANDA
// =====================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'perpustakaan_digital');

// Base URL Aplikasi -> WAJIB disesuaikan dengan folder project di server anda
// Contoh jika project ada di folder "perpus" pada htdocs / www:
define('BASE_URL', 'http://localhost/perpus/');

// Batas denda per hari keterlambatan
define('DENDA_PER_HARI', 2000);
// Lama masa pinjam (hari)
define('LAMA_PINJAM', 7);

// =====================================================
// KONEKSI DATABASE
// =====================================================
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

// =====================================================
// FUNGSI BANTUAN
// =====================================================
function is_login() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return is_login() && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_login()) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        header('Location: ' . BASE_URL . 'beranda.php');
        exit;
    }
}

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function format_tanggal($tgl) {
    if (!$tgl) return '-';
    $bulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($tgl);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Update status peminjaman yang sudah lewat jatuh tempo menjadi terlambat + hitung denda otomatis
function update_status_terlambat($conn) {
    $today = date('Y-m-d');
    $res = $conn->query("SELECT * FROM peminjaman WHERE status='aktif' AND jatuh_tempo < '$today'");
    while ($row = $res->fetch_assoc()) {
        $telat = (strtotime($today) - strtotime($row['jatuh_tempo'])) / 86400;
        $denda = $telat * DENDA_PER_HARI;
        $conn->query("UPDATE peminjaman SET status='terlambat', denda=$denda WHERE id={$row['id']}");
    }
}
if (isset($conn)) { update_status_terlambat($conn); }
