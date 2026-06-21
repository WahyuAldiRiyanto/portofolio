<?php
/**
 * admin/logout.php
 * -----------------------------------------------------------
 * Proses LOGOUT
 * Menghapus seluruh data session admin lalu mengarahkan
 * kembali ke halaman login.
 * (File tambahan agar sistem login admin lengkap/berfungsi)
 * -----------------------------------------------------------
 */

session_start();

// Menghapus semua data session
session_unset();
session_destroy();

// Mengarahkan kembali ke halaman login
header("Location: login.php");
exit();
?>
