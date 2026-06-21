<?php
/**
 * index.php
 * -----------------------------------------------------------
 * Halaman HOME / Beranda
 * Menampilkan: Foto profil, Nama, dan Deskripsi singkat
 * -----------------------------------------------------------
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Portofolio Wahyu Aldi Riyanto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ===================== HEADER & NAVIGASI ===================== -->
    <header>
        <div class="header-inner">
            <div class="logo">Wahyu Aldi Riyanto</div>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="tentang.php">Tentang Saya</a></li>
                    <li><a href="portfolio.php">Portofolio</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="admin/login.php">Login Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ===================== HERO / KONTEN UTAMA ===================== -->
    <main>
        <section class="hero">
            <div class="container">
                <!-- Foto Profil -->
                <img src="img/wahyu.jpg" alt="Foto Profil Wahyu Aldi Riyanto" class="foto-profil">

                <!-- Nama -->
                <h1>Wahyu Aldi Riyanto</h1>
                <h2>AI / Machine Learning Engineer</h2>

                <!-- Deskripsi Singkat -->
                <p>
                    Selamat datang di website portofolio pribadi saya. Saya adalah seorang mahasiswa
                    Teknik Informatika yang tertarik pada bidang Artificial Intelligence, Machine
                    Learning, dan Data Science. Di website ini Anda dapat melihat profil, biodata,
                    serta beberapa proyek yang pernah saya kerjakan.
                </p>

                <a href="portfolio.php" class="btn">Lihat Portofolio Saya</a>
            </div>
        </section>
    </main>

    <!-- ===================== FOOTER ===================== -->
    <footer>
        <p>&copy; 2026 Wahyu Aldi Riyanto. All rights reserved.</p>
    </footer>

</body>
</html>
