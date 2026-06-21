<?php
/**
 * admin/tambah.php
 * -----------------------------------------------------------
 * Halaman TAMBAH PROYEK (CREATE)
 * Menampilkan form untuk menambahkan data proyek baru ke
 * tabel "portfolio".
 * -----------------------------------------------------------
 */

session_start();
require_once "../koneksi.php";

// Proteksi halaman: hanya admin yang login boleh mengakses
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$pesan_error = "";

// Jika form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul_project = trim($_POST['judul_project']);
    $deskripsi     = trim($_POST['deskripsi']);
    $tanggal       = trim($_POST['tanggal']);

    // Validasi sederhana: semua field wajib diisi
    if ($judul_project === "" || $deskripsi === "" || $tanggal === "") {
        $pesan_error = "Semua field wajib diisi.";
    } else {
        // Menggunakan prepared statement agar aman dari SQL Injection
        $stmt = $koneksi->prepare("INSERT INTO portfolio (judul_project, deskripsi, tanggal) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul_project, $deskripsi, $tanggal);

        if ($stmt->execute()) {
            // Jika berhasil, arahkan kembali ke dashboard dengan status sukses
            header("Location: dashboard.php?status=tambah");
            exit();
        } else {
            $pesan_error = "Terjadi kesalahan saat menyimpan data.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek - Admin</title>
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
        <div class="form-box">
            <h2>Tambah Proyek</h2>

            <?php if ($pesan_error !== "") { ?>
                <div class="alert alert-error"><?= htmlspecialchars($pesan_error) ?></div>
            <?php } ?>

            <form action="tambah.php" method="POST">
                <div class="form-group">
                    <label for="judul_project">Judul Proyek</label>
                    <input type="text" id="judul_project" name="judul_project"
                           value="<?= isset($_POST['judul_project']) ? htmlspecialchars($_POST['judul_project']) : '' ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required><?= isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal"
                           value="<?= isset($_POST['tanggal']) ? htmlspecialchars($_POST['tanggal']) : '' ?>"
                           required>
                </div>

                <button type="submit" class="btn">Simpan</button>
                <a href="dashboard.php" class="btn-batal">Batal</a>
            </form>
        </div>
    </main>

</body>
</html>
<?php $koneksi->close(); ?>
