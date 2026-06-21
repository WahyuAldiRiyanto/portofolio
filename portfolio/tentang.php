<?php
/**
 * tentang.php
 * -----------------------------------------------------------
 * Halaman TENTANG SAYA
 * Menampilkan: Biodata, Riwayat Pendidikan, dan Hobi
 * -----------------------------------------------------------
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Saya - Portofolio Wahyu Aldi Riyanto</title>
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
                    <li><a href="tentang.php" class="active">Tentang Saya</a></li>
                    <li><a href="portfolio.php">Portofolio</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="admin/login.php">Login Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- ===================== BIODATA ===================== -->
        <section class="section">
            <div class="container">
                <h2 class="judul-section">Biodata</h2>
                <div class="card">
                    <table class="biodata-table">
                        <tr>
                            <td>Nama Lengkap</td>
                            <td>Wahyu Aldi Riyanto</td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>Laki-laki</td>
                        </tr>
                        <tr>
                            <td>Domisili</td>
                            <td>Pekanbaru, Riau, Indonesia</td>
                        </tr>
                        <tr>
                            <td>Bidang Minat</td>
                            <td>Artificial Intelligence, Machine Learning, Data Science</td>
                        </tr>
                        <tr>
                            <td>Deskripsi</td>
                            <td>
                                Saya adalah seorang mahasiswa yang tertarik pada bidang Machine
                                Learning, Data Science, dan Artificial Intelligence. Saya memiliki
                                ketertarikan dalam mengolah data, membangun model prediksi, serta
                                mengembangkan solusi berbasis teknologi untuk menyelesaikan
                                permasalahan nyata. Saya terus belajar dan mengembangkan kemampuan
                                dalam Python, analisis data, dan pengembangan model machine learning.
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </section>

        <!-- ===================== PENDIDIKAN ===================== -->
        <section class="section" style="background-color: var(--biru-muda);">
            <div class="container">
                <h2 class="judul-section">Riwayat Pendidikan</h2>
                <div class="card">
                    <table class="biodata-table">
                        <tr>
                            <td>2024 - Sekarang</td>
                            <td>Universitas Islam Riau &mdash; Teknik Informatika</td>
                        </tr>
                        <tr>
                            <td>2021 - 2024</td>
                            <td>SMAN 10 Pekanbaru &mdash; Jurusan MIPA</td>
                        </tr>
                    </table>
                </div>
            </div>
        </section>

        <!-- ===================== HOBI ===================== -->
        <section class="section">
            <div class="container">
                <h2 class="judul-section">Hobi</h2>
                <ul class="hobi-list">
                    <li>Membuat dan melatih model Machine Learning</li>
                    <li>Menonton anime / membaca manga</li>
                    <li>Mengembangkan game sederhana berbasis HTML5</li>
                    <li>Membaca artikel dan riset terbaru seputar AI</li>
                </ul>
            </div>
        </section>
    </main>

    <!-- ===================== FOOTER ===================== -->
    <footer>
        <p>&copy; 2026 Wahyu Aldi Riyanto. All rights reserved.</p>
    </footer>

</body>
</html>
