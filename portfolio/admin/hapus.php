<?php
/**
 * admin/hapus.php
 * -----------------------------------------------------------
 * Proses HAPUS PROYEK (DELETE)
 * File ini tidak menampilkan halaman/form, hanya menjalankan
 * proses penghapusan data berdasarkan id yang dikirim lewat
 * URL, lalu mengarahkan kembali ke dashboard.
 * -----------------------------------------------------------
 */

session_start();
require_once "../koneksi.php";

// Proteksi halaman: hanya admin yang login boleh mengakses
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Mengambil id proyek dari parameter URL (?id=...)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Menggunakan prepared statement untuk menghapus data dengan aman
    $stmt = $koneksi->prepare("DELETE FROM portfolio WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$koneksi->close();

// Setelah selesai menghapus, kembali ke dashboard dengan status sukses
header("Location: dashboard.php?status=hapus");
exit();
?>
