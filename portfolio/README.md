# Website Portofolio Pribadi - Wahyu Aldi Riyanto

Website portofolio sederhana menggunakan HTML, CSS, JavaScript, PHP, dan MySQL.

## 📁 Struktur Folder
```
portfolio/
│
├── css/
│   └── style.css          -> Styling utama (tema biru & putih, responsive)
│
├── img/
│   └── wahyu.jpg           -> Foto profil
│
├── admin/
│   ├── login.php           -> Halaman login admin
│   ├── dashboard.php        -> Daftar proyek + tombol Tambah/Edit/Hapus
│   ├── tambah.php           -> Form tambah proyek (Create)
│   ├── edit.php             -> Form edit proyek (Update)
│   ├── hapus.php            -> Proses hapus proyek (Delete)
│   └── logout.php           -> Proses logout admin
│
├── koneksi.php              -> Koneksi ke database MySQL
├── index.php                -> Halaman Home
├── tentang.php              -> Halaman Tentang Saya
├── portfolio.php            -> Halaman Portofolio (Read - publik)
├── kontak.php                -> Halaman Kontak
└── database.sql             -> File untuk membuat database & tabel
```

## 🚀 Cara Menjalankan (XAMPP / Laragon)

1. **Copy folder**
   Salin folder `portfolio` ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon).
   Contoh: `C:\xampp\htdocs\portfolio`

2. **Jalankan Apache & MySQL**
   Buka XAMPP/Laragon Control Panel, lalu start service **Apache** dan **MySQL**.

3. **Buat database**
   - Buka `http://localhost/phpmyadmin`
   - Klik tab **Import**, pilih file `database.sql`, lalu klik **Go**.
   - Atau buka tab **SQL**, copy-paste isi `database.sql`, lalu klik **Go**.
   - Database `portfolio_db` beserta tabel `users` dan `portfolio` akan otomatis terbuat,
     lengkap dengan data contoh.

4. **Sesuaikan koneksi (jika perlu)**
   Buka `koneksi.php`. Jika username/password MySQL Anda berbeda dari default XAMPP
   (username: `root`, password: kosong), silakan sesuaikan di file tersebut.

5. **Akses website**
   - Website utama: `http://localhost/portfolio/index.php`
   - Login admin : `http://localhost/portfolio/admin/login.php`

## 🔑 Akun Admin Default
```
Username : admin
Password : admin123
```

## ✨ Fitur
- **Halaman Home** – Foto profil, nama, dan deskripsi singkat.
- **Halaman Tentang Saya** – Biodata, riwayat pendidikan, dan hobi.
- **Halaman Portofolio** – Menampilkan daftar proyek dari database (real-time, ambil dari tabel `portfolio`).
- **Halaman Kontak** – Email, nomor HP, dan alamat.
- **Sistem Login Admin** – Menggunakan session PHP + password hash (bcrypt) agar aman.
- **CRUD Data Portofolio** (khusus admin, harus login dulu):
  - Tambah proyek baru (`tambah.php`)
  - Lihat semua proyek di dashboard (`dashboard.php`)
  - Edit proyek (`edit.php`)
  - Hapus proyek (`hapus.php`)

## 🛡️ Catatan Keamanan (sudah diterapkan)
- Password admin disimpan dalam bentuk **hash bcrypt** (bukan teks biasa), menggunakan
  `password_hash()` dan `password_verify()`.
- Semua query yang melibatkan input dari user (login, tambah, edit, hapus) menggunakan
  **prepared statement** (`bind_param`) untuk mencegah **SQL Injection**.
- Semua data yang ditampilkan ke HTML melewati `htmlspecialchars()` untuk mencegah **XSS**.
- Halaman admin (`dashboard.php`, `tambah.php`, `edit.php`, `hapus.php`) diproteksi
  dengan pengecekan `session`, sehingga tidak bisa diakses tanpa login.

## 🎨 Desain
- Warna dominan: **biru** (`#0b3d91`, `#1565c0`) dan **putih**.
- Murni CSS (tanpa Bootstrap/Tailwind), agar mudah dipelajari.
- Responsive: tampilan menyesuaikan otomatis di HP/tablet (lihat bagian `@media` di `style.css`).

## 📝 Cara Menambah Proyek Baru
1. Login di `admin/login.php`.
2. Di dashboard, klik tombol **+ Tambah Proyek**.
3. Isi Judul Proyek, Deskripsi, dan Tanggal, lalu klik **Simpan**.
4. Proyek otomatis muncul di halaman publik `portfolio.php`.
