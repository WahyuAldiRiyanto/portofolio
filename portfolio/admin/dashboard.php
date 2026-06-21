<?php
/**
 * admin/dashboard.php
 * -----------------------------------------------------------
 * Halaman DASHBOARD ADMIN
 * Menampilkan seluruh data portofolio dalam bentuk tabel,
 * dengan tombol untuk Tambah, Edit, dan Hapus data (CRUD).
 * Halaman ini hanya bisa diakses jika admin sudah login.
 * -----------------------------------------------------------
 */

session_start();
require_once "../koneksi.php";

// ----- PROTEKSI HALAMAN: cek apakah admin sudah login -----
// Jika belum login (session admin_id tidak ada), tendang ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Mengambil seluruh data portofolio dari database, terbaru di atas
$query = "SELECT * FROM portfolio ORDER BY tanggal DESC";
$hasil = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <div class="header-inner">
            <div class="logo">Dashboard Admin</div>
            <nav>
                <ul>
                    <li><a href="../index.php">Lihat Website</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="section">
            <div class="container">

                <div class="admin-header">
                    <h2 class="judul-section" style="margin-bottom:0;">
                        Selamat datang, <?= htmlspecialchars($_SESSION['admin_username']) ?>
                    </h2>
                    <a href="tambah.php" class="btn-tambah">+ Tambah Proyek</a>
                </div>

                <?php
                // Menampilkan pesan sukses jika ada (dikirim lewat URL setelah redirect)
                if (isset($_GET['status'])) {
                    if ($_GET['status'] === 'tambah') {
                        echo '<div class="alert alert-success">Proyek berhasil ditambahkan.</div>';
                    } elseif ($_GET['status'] === 'edit') {
                        echo '<div class="alert alert-success">Proyek berhasil diperbarui.</div>';
                    } elseif ($_GET['status'] === 'hapus') {
                        echo '<div class="alert alert-success">Proyek berhasil dihapus.</div>';
                    }
                }
                ?>

                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Proyek</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($hasil && $hasil->num_rows > 0) {
                            $no = 1;
                            while ($row = $hasil->fetch_assoc()) {
                                $id        = $row['id'];
                                $judul     = htmlspecialchars($row['judul_project']);
                                // Memotong deskripsi agar tabel tidak terlalu panjang
                                $deskripsi = htmlspecialchars(mb_strimwidth($row['deskripsi'], 0, 80, "..."));
                                $tanggal   = date("d-m-Y", strtotime($row['tanggal']));

                                echo "
                                <tr>
                                    <td>$no</td>
                                    <td>$judul</td>
                                    <td>$deskripsi</td>
                                    <td>$tanggal</td>
                                    <td class='aksi'>
                                        <a class='edit' href='edit.php?id=$id'>Edit</a>
                                        <a class='hapus' href='hapus.php?id=$id' onclick=\"return confirm('Yakin ingin menghapus proyek ini?');\">Hapus</a>
                                    </td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo '<tr><td colspan="5" class="kosong">Belum ada data proyek.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Wahyu Aldi Riyanto. All rights reserved.</p>
    </footer>

</body>
</html>
<?php $koneksi->close(); ?>
