<?php
/**
 * kontak.php
 * -----------------------------------------------------------
 * Halaman KONTAK
 * Menampilkan: Email, Nomor HP, dan Alamat
 * -----------------------------------------------------------
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Wahyu Aldi Riyanto</title>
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
                    <li><a href="portfolio.php">Portofolio</a></li>
                    <li><a href="kontak.php" class="active">Kontak</a></li>
                    <li><a href="admin/login.php">Login Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="section">
            <div class="container">
                <h2 class="judul-section">Hubungi Saya</h2>

                <div class="card kontak-list">
                    <div class="kontak-item">
                        <div class="ikon">&#9993;</div>
                        <div>
                            <span class="label">Email</span>
                            <span>wahyualdiriyanto80@gmail.com</span>
                        </div>
                    </div>

                    <div class="kontak-item">
                        <div class="ikon">&#9742;</div>
                        <div>
                            <span class="label">Nomor HP</span>
                            <span>0831-6203-1942</span>
                        </div>
                    </div>

                    <div class="kontak-item">
                        <div class="ikon">&#8962;</div>
                        <div>
                            <span class="label">Alamat</span>
                            <span>Pekanbaru, Riau, Indonesia</span>
                        </div>
                    </div>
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
