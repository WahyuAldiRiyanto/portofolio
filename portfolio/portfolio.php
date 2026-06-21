<?php
/**
 * portfolio.php
 * -----------------------------------------------------------
 * Halaman PORTOFOLIO
 * Menampilkan daftar proyek yang diambil dari tabel
 * "portfolio" di database (data ditampilkan untuk publik,
 * tanpa perlu login).
 * -----------------------------------------------------------
 */

// Memanggil file koneksi database
require_once "koneksi.php";

// Mengambil semua data dari tabel portfolio, diurutkan dari yang terbaru
$query = "SELECT * FROM portfolio ORDER BY tanggal DESC";
$hasil = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Wahyu Aldi Riyanto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ===================== HEADER & NAVIGASI ===================== -->
    <header>
        <div class="header-inner">
            <div class="logo">Wahyu Aldi Riyanto</div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="tentang.php">Tentang Saya</a></li>
                    <li><a href="portfolio.php" class="active">Portofolio</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="admin/login.php">Login Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="section">
            <div class="container">
                <h2 class="judul-section">Daftar Proyek</h2>

                <div class="grid-portofolio">
                    <?php
                    // Mengecek apakah ada data yang ditemukan
                    if ($hasil && $hasil->num_rows > 0) {
                        // Looping setiap baris data dan menampilkannya dalam bentuk card
                        while ($row = $hasil->fetch_assoc()) {
                            // htmlspecialchars() digunakan agar teks aman ditampilkan di HTML
                            $judul     = htmlspecialchars($row['judul_project']);
                            $deskripsi = htmlspecialchars($row['deskripsi']);
                            $tanggal   = date("d F Y", strtotime($row['tanggal']));
                            echo "
                            <div class='card proyek-card'>
                                <span class='tanggal'>$tanggal</span>
                                <h3>$judul</h3>
                                <p>$deskripsi</p>
                            </div>";
                        }
                    } else {
                        // Jika tidak ada data sama sekali
                        echo "<p class='kosong'>Belum ada proyek yang ditambahkan.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <!-- ===================== FOOTER ===================== -->
    <footer>
        <p>&copy; 2026 Wahyu Aldi Riyanto. All rights reserved.</p>
    </footer>

</body>
</html>
<?php
// Menutup koneksi database setelah selesai digunakan
$koneksi->close();
?>
