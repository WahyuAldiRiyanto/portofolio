<?php
/**
 * admin/login.php
 * -----------------------------------------------------------
 * Halaman LOGIN ADMIN
 * Admin memasukkan username & password, sistem akan
 * mengecek ke tabel "users" di database.
 * Jika berhasil, admin diarahkan ke dashboard.php
 * -----------------------------------------------------------
 */

// session_start() WAJIB dipanggil di awal sebelum ada output HTML apapun
session_start();

// Memanggil file koneksi database
// Catatan: path naik 1 folder (../) karena file ini ada di dalam folder admin/
require_once "../koneksi.php";

// Jika admin sudah login sebelumnya, langsung arahkan ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Variabel untuk menampung pesan error
$pesan_error = "";

// Mengecek apakah form sudah dikirim (submit) dengan method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari form dan membersihkannya dari spasi berlebih
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $pesan_error = "Username dan password wajib diisi.";
    } else {
        // Menggunakan prepared statement untuk mencegah SQL Injection
        $stmt = $koneksi->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $hasil = $stmt->get_result();

        if ($hasil->num_rows === 1) {
            $user = $hasil->fetch_assoc();

            // Mengecek password menggunakan password_verify()
            // karena password di database disimpan dalam bentuk hash (bcrypt)
            if (password_verify($password, $user['password'])) {
                // Login berhasil -> simpan data admin ke session
                $_SESSION['admin_id']       = $user['id'];
                $_SESSION['admin_username'] = $user['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                $pesan_error = "Username atau password salah.";
            }
        } else {
            $pesan_error = "Username atau password salah.";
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
    <title>Login Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <div class="header-inner">
            <div class="logo">Wahyu Aldi Riyanto</div>
            <nav>
                <ul>
                    <li><a href="../index.php">Kembali ke Website</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="form-box">
            <h2>Login Admin</h2>

            <?php if ($pesan_error !== "") { ?>
                <div class="alert alert-error"><?= htmlspecialchars($pesan_error) ?></div>
            <?php } ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn" style="width: 100%;">Login</button>
            </form>

            <p style="margin-top: 16px; font-size: 0.85rem; color: #777; text-align: center;">
                Default: username <b>admin</b> / password <b>admin123</b>
            </p>
        </div>
    </main>

</body>
</html>
