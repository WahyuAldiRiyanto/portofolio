<?php
/**
 * koneksi.php
 * -----------------------------------------------------------
 * File ini berfungsi untuk membuat koneksi ke database MySQL.
 * File ini akan di-include (require) di setiap halaman yang
 * membutuhkan akses ke database.
 * -----------------------------------------------------------
 */

// Konfigurasi koneksi database
// Silakan sesuaikan jika username/password MySQL Anda berbeda
$host     = "localhost";   // alamat server database (biasanya localhost)
$username = "root";        // username default XAMPP/Laragon
$password = "";            // password default XAMPP/Laragon (kosong)
$database = "portfolio_db"; // nama database yang sudah dibuat lewat database.sql

// Membuat koneksi menggunakan MySQLi
$koneksi = new mysqli($host, $username, $password, $database);

// Mengecek apakah koneksi berhasil atau gagal
if ($koneksi->connect_error) {
    // Jika gagal, hentikan eksekusi dan tampilkan pesan error
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

// Mengatur karakter set menjadi utf8mb4 agar mendukung semua karakter (termasuk emoji)
$koneksi->set_charset("utf8mb4");
?>
