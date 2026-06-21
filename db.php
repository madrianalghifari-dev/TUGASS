<?php
// ════════════════════════════════════════════════════════════
// FILE KONEKSI DATABASE
// Letakkan file ini di folder yang SAMA dengan portofolio-adrian.php
// dengan nama: db.php
// ════════════════════════════════════════════════════════════

// ─── KONFIGURASI DATABASE ─────────────────────────────────────
// Sesuaikan nilai di bawah ini dengan kredensial database kamu.
// Jika pakai XAMPP/Laragon lokal, biasanya nilai default sudah benar.

$host_db   = "localhost";   // alamat server database
$user_db   = "root";        // username database
$pass_db   = "";            // password database (kosongkan jika tidak ada)
$nama_db   = "portofolio_adrian"; // nama database yang dipakai

// ─── BUAT KONEKSI ──────────────────────────────────────────────
$conn = new mysqli($host_db, $user_db, $pass_db);

// cek koneksi ke server database
if ($conn->connect_error) {
    die("Koneksi ke server database gagal: " . $conn->connect_error);
}

// ─── BUAT DATABASE OTOMATIS JIKA BELUM ADA ─────────────────────
$buat_db = $conn->query("CREATE DATABASE IF NOT EXISTS `$nama_db`");
if (!$buat_db) {
    die("Gagal membuat database: " . $conn->error);
}

// ─── PILIH DATABASE YANG AKAN DIPAKAI ──────────────────────────
$pilih_db = $conn->select_db($nama_db);
if (!$pilih_db) {
    die("Gagal memilih database: " . $conn->error);
}

// ─── SET ENCODING KE UTF-8 (agar teks & emoji tampil benar) ───
$conn->set_charset("utf8mb4");
?>