# Aplikasi PPDB - SMK PGRI 2 Ponorogo

Proyek ujian praktik ASAS Ganjil XII RPL. Dibuat menggunakan PHP Native, HTML, CSS, Bootstrap 5, JavaScript, MySQL, dan XAMPP.

## Fitur sesuai jobsheet
- Halaman utama sekolah dan informasi sembilan jurusan: RPL, TKJ, DKV, TSM, TKR, TAB, TPL, TPM, dan TBKR.
- Identitas visual sekolah dengan logo resmi, foto kegiatan industri/sekolah, serta ikon khusus untuk sembilan program keahlian.
- Formulir lengkap: nama, NISN, tempat/tanggal lahir, jenis kelamin, alamat, asal sekolah, nomor HP, jurusan.
- Validasi sisi klien (HTML5 + JavaScript) dan sisi server (PHP).
- NISN tepat 10 digit, disimpan sebagai VARCHAR(10), dan unik di database.
- Ringkasan data menggunakan Bootstrap Modal sebelum pengiriman.
- Penyimpanan MySQL menggunakan PDO prepared statement.
- Penanganan NISN ganda, token CSRF, output escaping, dan halaman hasil pendaftaran.
- Area Admin: login aman, dashboard statistik, pencarian/filter, detail, edit/hapus, verifikasi, serta status Menunggu/Diterima/Ditolak.
- Notifikasi pendaftar baru di dashboard dan email, ekspor laporan CSV yang kompatibel dengan Excel, serta cetak/simpan PDF dari browser.
- Diagram Use Case, Activity, Flowchart, serta screenshot antarmuka contoh tersedia di folder terkait.

## Instalasi pada XAMPP
1. Salin folder `UJIAN_PPDB_DAFIQ_YUSRON_HABIBI` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql`, lalu klik **Import/Kirim**. File SQL akan membuat database `db_ppdb` dan tabel aplikasi termasuk tabel admin/notifikasi.
5. Periksa `config/database.php`. Konfigurasi standar XAMPP: host `127.0.0.1`, database `db_ppdb`, user `root`, password kosong. Sesuaikan bila konfigurasi MySQL Anda berbeda.
6. Buka `http://localhost/UJIAN_PPDB_DAFIQ_YUSRON_HABIBI/`.
7. Klik **Daftar Sekarang**, isi formulir, periksa ringkasan, lalu setujui pengiriman.
8. Buka phpMyAdmin → database `db_ppdb` → tabel `pendaftaran` untuk memastikan data tersimpan.
9. Untuk database lama yang sudah berisi tabel `pendaftaran`, jalankan `database_admin_migration.sql` **satu kali** melalui phpMyAdmin sebelum membuka halaman admin.
10. Jalankan `composer install` dari folder proyek untuk memasang PHPMailer.
11. Dari komputer server, buka `http://localhost/UJIAN_PPDB_DAFIQ_YUSRON_HABIBI/admin/setup.php` untuk membuat akun admin pertama (username, email notifikasi, dan password minimal 12 karakter). Setup hanya menerima koneksi localhost dan terkunci otomatis setelah akun dibuat. Login selanjutnya tersedia di `/admin/login.php`.

### Email notifikasi admin
Notifikasi di dashboard langsung aktif. Email menggunakan Gmail SMTP (`smtp.gmail.com:587`) dan dikirim ke alamat admin. Untuk mengaktifkannya:
1. Aktifkan Verifikasi 2 Langkah pada akun Google, lalu buat **App Password** untuk aplikasi ini. Jangan gunakan atau bagikan password Gmail utama.
2. Buka `config/mail.local.php` dan ganti nilai `password` dengan App Password. File ini diabaikan Git; jangan kirimkan isinya atau memasukkan password ke source code.
3. Jika notifikasi lama berstatus gagal, buka halaman Notifikasi admin dan klik **Coba kirim email lagi** setelah konfigurasi selesai.

Username/pengirim sudah disetel ke `dapikhabibii@gmail.com`; penerima notifikasi admin tersimpan di database. Error SMTP akan ditampilkan pada notifikasi dan dicatat di log PHP.

Laporan CSV dapat dibuka di Excel. Untuk PDF, gunakan tombol **Cetak / Simpan PDF** lalu pilih printer **Save as PDF** pada dialog browser.

## Identitas visual sekolah
Logo STERIDA, lambang sekolah, dan foto latar diambil dari situs resmi [SMK PGRI 2 Ponorogo](https://smkpgri2ponorogo.sch.id/), termasuk halaman [sejarah sekolah](https://smkpgri2ponorogo.sch.id/sejarah/). Ikon program keahlian adalah ilustrasi lokal untuk sembilan pilihan jurusan aplikasi, bukan klaim sebagai logo resmi masing-masing jurusan.

## Persyaratan
- PHP dengan ekstensi `pdo_mysql` aktif.
- MySQL/MariaDB berjalan.
- Browser modern.
- Koneksi internet diperlukan untuk memuat Bootstrap 5 dan Google Fonts dari CDN. CSS utama tetap menyediakan tata letak dan gaya kustom.

## Event JavaScript yang dapat didemonstrasikan
| Event | Elemen | Respons |
|---|---|---|
| onclick | Tombol “Ya, kirim pendaftaran” | Menetapkan persetujuan dan mengirim form |
| onchange | Dropdown jurusan | Menampilkan pilihan jurusan |
| oninput | Input nama | Menampilkan umpan balik nama secara langsung |
| onsubmit | Form pendaftaran | Memvalidasi data dan membuka modal ringkasan |
| onkeyup | Input NISN | Menampilkan penghitung dan pemeriksaan 10 digit |

## Struktur folder
- `index.php`, `form.php`, `proses_pendaftaran.php`, `hasil.php`
- `admin/` untuk setup/login, dashboard, pengelolaan pendaftar, notifikasi, dan laporan
- `config/database.php`
- `includes/` untuk bootstrap sesi, helper, header, footer
- `assets/css/style.css` dan `assets/js/app.js`
- `database.sql`
- `diagrams/` file PNG dan DOT diagram
- `screenshots/` pratinjau halaman utama, formulir, modal, dan hasil

## Catatan pengujian
Sintaks PHP dan alur tampilan diperiksa saat penyusunan. Penyimpanan MySQL harus diuji lagi pada XAMPP lokal karena keberhasilan koneksi bergantung pada layanan MySQL, ekstensi `pdo_mysql`, dan kredensial di komputer pengguna. Gunakan skenario pengujian dalam laporan sebagai daftar uji, lalu tandai hasil sebenarnya setelah menjalankan aplikasi.
