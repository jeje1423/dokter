# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Sistem Informasi Rekam Medis Berbasis Web
### Klinik Gigi Dinda Dental Smile Jambi

**Versi:** 1.0  
**Status:** Rancangan awal  
**Platform:** Web  
**Backend:** PHP Native (PHP 8.2+)  
**Database:** MySQL  
**Frontend:** HTML, CSS, JavaScript, Bootstrap 5  
**Server pengembangan:** XAMPP  
**Editor:** Visual Studio Code

---

## 1. Ringkasan Proyek

Sistem Informasi Rekam Medis Berbasis Web pada Klinik Gigi Dinda Dental Smile Jambi merupakan aplikasi internal klinik untuk mengelola data pasien, kunjungan, pemeriksaan, diagnosis, tindakan perawatan, serta riwayat rekam medis secara terkomputerisasi.

Saat ini pencatatan rekam medis masih menggunakan kertas. Sistem yang dikembangkan diharapkan membantu proses pencatatan, pencarian, dan penyimpanan riwayat pemeriksaan agar lebih terstruktur.

Aplikasi memiliki **dua role saja: Admin dan Dokter**. Tidak ada akun pasien pada ruang lingkup versi pertama.

## 2. Tujuan Produk

1. Mendigitalisasi pengelolaan data pasien dan rekam medis.
2. Mempermudah admin mencatat pasien dan kunjungan.
3. Mempermudah dokter mencatat hasil pemeriksaan, diagnosis, dan tindakan.
4. Memudahkan penelusuran riwayat pemeriksaan pasien.
5. Menyediakan laporan yang dapat ditampilkan dan dicetak.
6. Membatasi akses data sesuai tugas Admin dan Dokter.

## 3. Sasaran Pengguna dan Hak Akses

### 3.1 Admin
Admin bertugas mengelola administrasi sistem.

Hak akses:
- Login dan logout.
- Melihat dashboard admin.
- Mengelola data pasien (tambah, lihat, ubah).
- Mengelola data dokter.
- Mencatat dan mengelola kunjungan pasien.
- Melihat data rekam medis.
- Mengelola data tindakan.
- Mengelola akun pengguna Admin dan Dokter.
- Melihat dan mencetak laporan.

**Catatan:** Penghapusan data pasien/rekam medis sebaiknya tidak dilakukan secara permanen apabila sudah memiliki riwayat. Gunakan status nonaktif atau mekanisme koreksi yang tercatat.

### 3.2 Dokter
Dokter bertugas melakukan pemeriksaan dan mencatat informasi medis.

Hak akses:
- Login dan logout.
- Melihat dashboard dokter.
- Melihat daftar kunjungan pasien.
- Melihat identitas pasien dan riwayat pemeriksaan.
- Mengisi rekam medis pada kunjungan yang ditangani.
- Mengisi keluhan, riwayat penyakit, hasil pemeriksaan, diagnosis, tindakan, dan catatan dokter.
- Menyimpan dan melihat rekam medis yang dibuatnya.

Dokter tidak memiliki akses untuk mengelola akun pengguna atau mengubah data administrasi yang menjadi kewenangan Admin.

## 4. Ruang Lingkup Versi Pertama (MVP)

### Termasuk dalam ruang lingkup
1. Autentikasi login dan logout.
2. Dashboard berdasarkan role.
3. Manajemen data pasien.
4. Manajemen data dokter.
5. Pencatatan kunjungan.
6. Pencatatan rekam medis.
7. Riwayat rekam medis pasien.
8. Master data tindakan.
9. Manajemen akun pengguna.
10. Laporan dan fitur cetak.

### Tidak termasuk dalam ruang lingkup
- Pendaftaran pasien secara mandiri/online.
- Akun atau portal pasien.
- Reservasi online.
- Pembayaran dan kasir.
- Stok/inventaris obat.
- Konsultasi online.
- Integrasi dengan BPJS atau sistem eksternal.
- Aplikasi mobile native.

Fitur resep/obat dan odontogram visual belum menjadi fitur wajib. Keduanya dapat ditambahkan setelah kebutuhan klinik dikonfirmasi.

## 5. Kebutuhan Fungsional

### FR-01: Login dan Logout
- Pengguna memasukkan username dan password.
- Sistem memvalidasi kredensial.
- Sistem mengarahkan pengguna ke dashboard sesuai role.
- Pengguna dapat logout dan session diakhiri.
- Password disimpan dalam bentuk hash, bukan teks biasa.

### FR-02: Dashboard
Dashboard Admin menampilkan:
- Jumlah pasien.
- Jumlah dokter aktif.
- Jumlah kunjungan.
- Jumlah rekam medis.
- Daftar kunjungan terbaru.

Dashboard Dokter menampilkan:
- Daftar kunjungan yang menunggu pemeriksaan.
- Jumlah pemeriksaan yang telah dilakukan.
- Riwayat pemeriksaan terbaru yang menjadi kewenangannya.

### FR-03: Data Pasien
Admin dapat:
- Menambahkan pasien.
- Melihat daftar dan detail pasien.
- Mengubah data pasien.
- Mencari pasien berdasarkan nomor rekam medis atau nama.
- Melihat riwayat kunjungan dan rekam medis pasien.

Data minimal pasien:
- Nomor rekam medis (unik).
- NIK (opsional sesuai kebutuhan klinik).
- Nama lengkap.
- Jenis kelamin.
- Tempat lahir.
- Tanggal lahir.
- Alamat.
- Nomor telepon.
- Tanggal pendaftaran.

Nomor rekam medis harus unik dan tidak berubah ketika pasien datang kembali.

### FR-04: Data Dokter
Admin dapat:
- Menambah data dokter.
- Melihat daftar dan detail dokter.
- Mengubah data dokter.
- Mengaktifkan atau menonaktifkan dokter.

Data dokter:
- Nama dokter.
- Nomor telepon.
- Spesialisasi (jika ada).
- Status aktif.

### FR-05: Kunjungan Pasien
Admin dapat:
- Membuat kunjungan untuk pasien yang sudah terdaftar.
- Memilih pasien.
- Mencatat tanggal dan waktu kunjungan.
- Mencatat keluhan awal.
- Melihat status kunjungan.

Status kunjungan:
- Menunggu.
- Diperiksa.
- Selesai.

Setiap kunjungan terhubung dengan satu pasien. Kunjungan yang selesai dapat memiliki satu rekam medis utama.

### FR-06: Rekam Medis
Dokter dapat:
- Membuka daftar kunjungan.
- Memilih kunjungan yang akan diperiksa.
- Melihat identitas pasien.
- Melihat riwayat pemeriksaan sebelumnya.
- Mengisi keluhan utama.
- Mengisi riwayat penyakit/alergi yang relevan.
- Mengisi hasil pemeriksaan.
- Mengisi diagnosis.
- Mengisi tindakan/perawatan.
- Menambahkan catatan dokter.
- Menyimpan rekam medis.

Setiap rekam medis terhubung dengan pasien, kunjungan, dan dokter pemeriksa. Pencatatan medis hanya dilakukan oleh dokter yang memiliki kewenangan.

### FR-07: Riwayat Rekam Medis
- Sistem menampilkan riwayat pemeriksaan berdasarkan pasien.
- Riwayat menampilkan tanggal, dokter, keluhan, diagnosis, dan tindakan.
- Dokter dapat melihat riwayat untuk mendukung pemeriksaan berikutnya.
- Data riwayat tidak dihapus secara permanen melalui penggunaan normal aplikasi.

### FR-08: Master Tindakan
Admin dapat mengelola daftar tindakan yang tersedia di klinik:
- Menambah tindakan.
- Mengubah tindakan.
- Mengaktifkan/menonaktifkan tindakan.

Dokter dapat memilih satu atau lebih tindakan ketika mengisi rekam medis.

### FR-09: Manajemen Pengguna
Admin dapat:
- Membuat akun Admin atau Dokter.
- Mengubah username dan status akun.
- Mengatur ulang password.
- Menonaktifkan akun.

Setiap akun memiliki tepat satu role: `admin` atau `dokter`. Akun dokter dihubungkan dengan data dokter.

### FR-10: Laporan
Admin dapat:
- Melihat laporan kunjungan berdasarkan rentang tanggal.
- Melihat laporan rekam medis berdasarkan rentang tanggal.
- Mencari laporan berdasarkan pasien.
- Membuka halaman cetak.
- Mencetak atau menyimpan halaman sebagai PDF melalui browser.

Dokter dapat melihat rekam medis yang diperlukan untuk pelayanan sesuai hak aksesnya. Akses laporan administratif penuh menjadi kewenangan Admin.

## 6. Kebutuhan Nonfungsional

- **Keamanan:** autentikasi, session, kontrol role, prepared statement, validasi input, dan proteksi CSRF.
- **Privasi:** hanya pengguna berwenang yang dapat melihat data medis.
- **Kemudahan penggunaan:** antarmuka sederhana dan konsisten.
- **Responsif:** tampilan dapat digunakan pada desktop, tablet, dan ponsel.
- **Kinerja:** daftar data menggunakan pagination jika jumlah data bertambah.
- **Keandalan:** transaksi database digunakan pada proses penyimpanan yang melibatkan beberapa tabel.
- **Backup:** database dicadangkan secara berkala dan backup tidak disimpan pada folder publik web.
- **Audit:** perubahan penting pada rekam medis dicatat, termasuk pengguna, waktu, dan perubahan yang dilakukan.

## 7. Aturan Bisnis

1. Sistem hanya memiliki dua role: Admin dan Dokter.
2. Setiap pasien memiliki satu nomor rekam medis unik.
3. Pasien lama menggunakan data pasien yang sama saat kunjungan berikutnya.
4. Setiap kunjungan harus terhubung dengan satu pasien.
5. Satu kunjungan hanya memiliki satu rekam medis utama pada versi pertama.
6. Setiap rekam medis harus memiliki dokter pemeriksa.
7. Hanya Dokter yang dapat membuat atau mengubah catatan medis.
8. Admin dapat melihat rekam medis untuk kebutuhan administrasi, tetapi tidak mengubah isi klinisnya.
9. Data medis tidak boleh dihapus permanen melalui fungsi CRUD biasa.
10. Akun nonaktif tidak dapat login.
11. Pengguna tidak boleh mengakses halaman atau aksi di luar role-nya hanya dengan mengubah URL.
12. Sistem mencatat waktu pembuatan dan perubahan data penting.

## 8. Rancangan Database Awal

Database yang disarankan: `db_rekam_medis_gigi`.

### 8.1 Tabel `users`
- `id` INT, primary key, auto increment
- `dokter_id` INT, nullable, foreign key ke `dokter.id`
- `nama` VARCHAR(100)
- `username` VARCHAR(50), unique
- `password` VARCHAR(255)
- `role` ENUM('admin','dokter')
- `status` ENUM('aktif','nonaktif')
- `created_at` DATETIME
- `updated_at` DATETIME, nullable

### 8.2 Tabel `pasien`
- `id` INT, primary key, auto increment
- `no_rm` VARCHAR(20), unique
- `nik` VARCHAR(16), nullable
- `nama` VARCHAR(100)
- `jenis_kelamin` ENUM('L','P')
- `tempat_lahir` VARCHAR(100), nullable
- `tanggal_lahir` DATE, nullable
- `alamat` TEXT
- `no_hp` VARCHAR(20), nullable
- `created_at` DATETIME
- `updated_at` DATETIME, nullable

### 8.3 Tabel `dokter`
- `id` INT, primary key, auto increment
- `nama_dokter` VARCHAR(100)
- `no_hp` VARCHAR(20), nullable
- `spesialisasi` VARCHAR(100), nullable
- `status` ENUM('aktif','nonaktif')
- `created_at` DATETIME

### 8.4 Tabel `kunjungan`
- `id` INT, primary key, auto increment
- `pasien_id` INT, foreign key ke `pasien.id`
- `tanggal_kunjungan` DATETIME
- `keluhan_awal` TEXT, nullable
- `status` ENUM('menunggu','diperiksa','selesai')
- `created_by` INT, foreign key ke `users.id`
- `created_at` DATETIME

### 8.5 Tabel `rekam_medis`
- `id` INT, primary key, auto increment
- `kunjungan_id` INT, unique, foreign key ke `kunjungan.id`
- `pasien_id` INT, foreign key ke `pasien.id`
- `dokter_id` INT, foreign key ke `dokter.id`
- `riwayat_penyakit` TEXT, nullable
- `hasil_pemeriksaan` TEXT
- `diagnosis` TEXT
- `catatan_dokter` TEXT, nullable
- `created_at` DATETIME
- `updated_at` DATETIME, nullable

### 8.6 Tabel `tindakan`
- `id` INT, primary key, auto increment
- `nama_tindakan` VARCHAR(150)
- `keterangan` TEXT, nullable
- `status` ENUM('aktif','nonaktif')
- `created_at` DATETIME

### 8.7 Tabel `detail_tindakan`
- `id` INT, primary key, auto increment
- `rekam_medis_id` INT, foreign key ke `rekam_medis.id`
- `tindakan_id` INT, foreign key ke `tindakan.id`
- `keterangan` TEXT, nullable

### Catatan rancangan database
- Tabel `obat` tidak dimasukkan ke MVP karena fitur resep belum dikonfirmasi sebagai kebutuhan.
- Tabel `audit_log` disarankan untuk mencatat perubahan data penting, khususnya perubahan rekam medis.
- Struktur akhir harus divalidasi dengan alur kerja klinik sebelum implementasi.
- Gunakan InnoDB, foreign key, index pada kolom pencarian, dan aturan penghapusan yang menjaga integritas data.

## 9. Struktur Folder PHP Native

Gunakan pola modular sederhana. Semua request diarahkan melalui `public/index.php`, sedangkan file konfigurasi dan kode internal ditempatkan di luar document root jika konfigurasi server memungkinkan.

```text
rekam-medis-gigi/
│
├── app/
│   ├── config/
│   │   ├── database.php
│   │   └── app.php
│   │
│   ├── core/
│   │   ├── Database.php
│   │   ├── Router.php
│   │   ├── Auth.php
│   │   ├── Controller.php
│   │   └── Helper.php
│   │
│   ├── middleware/
│   │   ├── auth.php
│   │   └── role.php
│   │
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PasienController.php
│   │   ├── DokterController.php
│   │   ├── KunjunganController.php
│   │   ├── RekamMedisController.php
│   │   ├── TindakanController.php
│   │   ├── LaporanController.php
│   │   └── UserController.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Pasien.php
│   │   ├── Dokter.php
│   │   ├── Kunjungan.php
│   │   ├── RekamMedis.php
│   │   └── Tindakan.php
│   │
│   └── views/
│       ├── layouts/
│       │   ├── header.php
│       │   ├── navbar.php
│       │   ├── sidebar.php
│       │   └── footer.php
│       ├── auth/
│       │   └── login.php
│       ├── dashboard/
│       │   ├── admin.php
│       │   └── dokter.php
│       ├── pasien/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── detail.php
│       ├── dokter/
│       │   ├── index.php
│       │   ├── create.php
│       │   └── edit.php
│       ├── kunjungan/
│       │   ├── index.php
│       │   ├── create.php
│       │   └── detail.php
│       ├── rekam_medis/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── detail.php
│       │   └── edit.php
│       ├── tindakan/
│       │   ├── index.php
│       │   └── form.php
│       ├── laporan/
│       │   ├── index.php
│       │   └── cetak.php
│       └── users/
│           ├── index.php
│           └── form.php
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/
│       │   └── style.css
│       ├── js/
│       │   └── script.js
│       ├── img/
│       └── vendor/
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── storage/
│   └── logs/
│
├── tests/
│   └── blackbox-test-cases.md
│
├── .gitignore
└── README.md
```

### Tanggung jawab tiap bagian
- `config/`: konfigurasi aplikasi dan database.
- `core/`: fungsi inti, koneksi database, router, autentikasi, dan helper.
- `middleware/`: pemeriksaan login dan role.
- `controllers/`: menerima request, memvalidasi input, memanggil model, dan menentukan response.
- `models/`: query dan interaksi database menggunakan PDO.
- `views/`: file tampilan HTML/PHP.
- `public/`: satu-satunya folder yang diakses langsung oleh browser.
- `database/`: skema dan data awal database.
- `storage/`: log aplikasi; tidak boleh dapat diakses publik.
- `tests/`: skenario pengujian.

## 10. Rekomendasi Alur Aplikasi

1. Pengguna membuka halaman login.
2. Sistem memvalidasi username dan password.
3. Sistem memeriksa status akun dan role.
4. Admin masuk ke dashboard Admin; Dokter masuk ke dashboard Dokter.
5. Admin mendaftarkan pasien baru jika pasien belum terdaftar.
6. Admin membuat catatan kunjungan pasien.
7. Dokter membuka daftar kunjungan dan memilih pasien.
8. Dokter melihat riwayat pemeriksaan jika tersedia.
9. Dokter melakukan pemeriksaan dan mengisi rekam medis.
10. Sistem menyimpan rekam medis dan memperbarui status kunjungan menjadi selesai.
11. Admin dapat melihat laporan dan mencetak data sesuai kewenangan.

## 11. Teknologi dan Standar Implementasi

| Komponen | Pilihan |
|---|---|
| Bahasa backend | PHP Native 8.2+ |
| Database | MySQL |
| Akses database | PDO |
| Frontend | HTML5, CSS3, JavaScript |
| Framework CSS | Bootstrap 5 |
| Server lokal | XAMPP |
| Editor | Visual Studio Code |
| Pola aplikasi | Modular / MVC sederhana |
| Pengujian | Black Box Testing |

Standar coding:
- Gunakan `declare(strict_types=1);` bila sesuai dengan pola proyek.
- Gunakan `require_once` atau autoloader sederhana secara konsisten.
- Pisahkan query database dari file view.
- Gunakan PDO prepared statements.
- Validasi seluruh input di sisi server.
- Escape output menggunakan `htmlspecialchars()`.
- Gunakan token CSRF untuk request yang mengubah data.
- Regenerasi session ID setelah login.
- Terapkan pemeriksaan role pada controller/action, bukan hanya menyembunyikan menu.
- Gunakan transaksi database untuk penyimpanan yang melibatkan beberapa tabel.
- Simpan konfigurasi rahasia di luar folder publik.

## 12. Kriteria Penerimaan (Acceptance Criteria)

| ID | Fitur | Kriteria diterima |
|---|---|---|
| AC-01 | Login | Admin dan Dokter dapat login dengan akun aktif |
| AC-02 | Role | Admin tidak dapat mengakses fungsi khusus Dokter dan sebaliknya |
| AC-03 | Pasien | Admin dapat menambah, melihat, mengubah, dan mencari pasien |
| AC-04 | Dokter | Admin dapat mengelola data dokter |
| AC-05 | Kunjungan | Admin dapat mencatat kunjungan untuk pasien terdaftar |
| AC-06 | Rekam medis | Dokter dapat menyimpan pemeriksaan pada kunjungan |
| AC-07 | Riwayat | Riwayat pasien tampil berdasarkan tanggal pemeriksaan |
| AC-08 | Tindakan | Dokter dapat memilih tindakan yang tersedia |
| AC-09 | Laporan | Admin dapat memfilter dan mencetak laporan |
| AC-10 | Keamanan | Input tervalidasi dan query menggunakan prepared statement |

## 13. Rencana Pengujian Black Box

| No. | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Login dengan akun benar | Berhasil masuk sesuai role |
| 2 | Login dengan password salah | Sistem menolak login |
| 3 | Akun nonaktif mencoba login | Sistem menolak login |
| 4 | Admin menambah pasien valid | Data pasien tersimpan |
| 5 | Admin memasukkan nomor RM duplikat | Sistem menolak duplikasi |
| 6 | Admin membuat kunjungan | Kunjungan tersimpan |
| 7 | Dokter mengisi rekam medis | Rekam medis tersimpan |
| 8 | Dokter membuka riwayat pasien | Riwayat tampil sesuai pasien |
| 9 | Role tidak berwenang membuka URL | Akses ditolak |
| 10 | Admin mencetak laporan | Halaman laporan siap dicetak |

## 14. Tahapan Pengembangan

1. **Analisis kebutuhan:** konfirmasi alur kerja admin dan dokter serta formulir rekam medis kertas yang digunakan klinik.
2. **Perancangan:** finalisasi ERD, struktur tabel, use case, activity diagram, dan wireframe.
3. **Persiapan proyek:** membuat struktur folder, konfigurasi PHP, koneksi PDO, dan database.
4. **Autentikasi:** membangun login, logout, session, dan role.
5. **Modul administrasi:** membangun pasien, dokter, kunjungan, dan pengguna.
6. **Modul medis:** membangun pemeriksaan, rekam medis, tindakan, dan riwayat.
7. **Laporan:** membangun filter dan cetak.
8. **Pengujian:** melakukan Black Box Testing, uji hak akses, dan validasi data.
9. **Penyelesaian:** dokumentasi, backup, dan persiapan penggunaan.

## 15. Asumsi dan Hal yang Perlu Divalidasi

PRD ini adalah rancangan awal berdasarkan kebutuhan yang telah dijelaskan. Sebelum implementasi final, konfirmasikan kepada pihak klinik:
- Kolom apa saja yang ada pada formulir rekam medis kertas.
- Apakah klinik membutuhkan odontogram atau cukup catatan pemeriksaan berbentuk teks.
- Apakah resep obat perlu dicatat dalam sistem.
- Apakah admin boleh mengoreksi data administratif setelah kunjungan selesai.
- Format laporan dan cetak yang dibutuhkan.
- Apakah dokter dapat melihat seluruh riwayat pasien atau hanya pasien yang ditanganinya.

Jangan menggunakan data pasien asli untuk pengembangan atau pengujian tanpa izin dan perlindungan yang sesuai. Gunakan data dummy selama proses development.

---

**Akhir dokumen PRD — Versi 1.0**
