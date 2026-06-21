<?php
/**
 * admin/edit.php
 * -----------------------------------------------------------
 * Halaman EDIT PROYEK (UPDATE)
 * Menampilkan form yang sudah terisi data lama, lalu
 * memperbarui data tersebut di tabel "portfolio".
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
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];
$pesan_error = "";

// Mengambil data proyek berdasarkan id untuk ditampilkan di form
$stmt = $koneksi->prepare("SELECT * FROM portfolio WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$hasil = $stmt->get_result();

// Jika data dengan id tersebut tidak ditemukan, kembali ke dashboard
if ($hasil->num_rows === 0) {
    header("Location: dashboard.php");
    exit();
}

$data = $hasil->fetch_assoc();
$stmt->close();

// Jika form sudah disubmit (proses update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul_project = trim($_POST['judul_project']);
    $deskripsi     = trim($_POST['deskripsi']);
    $tanggal       = trim($_POST['tanggal']);

    if ($judul_project === "" || $deskripsi === "" || $tanggal === "") {
        $pesan_error = "Semua field wajib diisi.";
    } else {
        $stmt = $koneksi->prepare("UPDATE portfolio SET judul_project = ?, deskripsi = ?, tanggal = ? WHERE id = ?");
        $stmt->bind_param("sssi", $judul_project, $deskripsi, $tanggal, $id);

        if ($stmt->execute()) {
            header("Location: dashboard.php?status=edit");
            exit();
        } else {
            $pesan_error = "Terjadi kesalahan saat memperbarui data.";
        }

        $stmt->close();
    }

    // Menyimpan data yang baru diketik supaya form tidak kosong saat error
    $data['judul_project'] = $judul_project;
    $data['deskripsi']     = $deskripsi;
    $data['tanggal']       = $tanggal;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Proyek - Admin</title>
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
            <h2>Edit Proyek</h2>

            <?php if ($pesan_error !== "") { ?>
                <div class="alert alert-error"><?= htmlspecialchars($pesan_error) ?></div>
            <?php } ?>

            <form action="edit.php?id=<?= $id ?>" method="POST">
                <div class="form-group">
                    <label for="judul_project">Judul Proyek</label>
                    <input type="text" id="judul_project" name="judul_project"
                           value="<?= htmlspecialchars($data['judul_project']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal"
                           value="<?= htmlspecialchars($data['tanggal']) ?>" required>
                </div>

                <button type="submit" class="btn">Update</button>
                <a href="dashboard.php" class="btn-batal">Batal</a>
            </form>
        </div>
    </main>

</body>
</html>
<?php $koneksi->close(); ?>
