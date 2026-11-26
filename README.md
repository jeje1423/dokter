# Sistem Informasi Rekam Medis Berbasis Web
## Klinik Gigi Dinda Dental Smile Jambi

Aplikasi pengelolaan data pasien, kunjungan, pemeriksaan, diagnosis, tindakan, serta rekam medis berbasis web menggunakan **PHP Native 8.2+**, **MySQL**, **PDO**, dan **Bootstrap 5**.

---

## 🛠️ Spesifikasi Teknologi
- **Bahasa Backend:** PHP 8.2 atau lebih baru
- **Database:** MySQL
- **Akses Database:** PHP Data Objects (PDO) dengan prepared statements
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, FontAwesome
- **Server Lokal:** XAMPP (Apache & MySQL)
- **Code Editor:** Visual Studio Code
- **Role Pengguna:** Admin dan Dokter

---

## 📁 Struktur Folder Proyek
Proyek ini dirancang secara modular dan rapi:
```text
rekam-medis-gigi/
├── app/
│   ├── config/       # Konfigurasi aplikasi & database
│   ├── core/         # Core (Database, Router, Auth, Controller, Helper)
│   ├── middleware/   # Pemeriksaan sesi & role (auth, role)
│   ├── controllers/  # Mengatur logika request & response
│   ├── models/       # Interaksi database dengan PDO
│   └── views/        # Tampilan HTML / PHP (layouts, auth, errors, dll)
├── public/           # Document root web (index.php, .htaccess, assets)
├── database/         # Skema SQL (schema.sql & seed.sql)
├── storage/          # Log & penyimpanan internal
├── tests/            # Skenario pengujian (blackbox-test-cases.md)
├── .gitignore
└── README.md
```

---

## 🚀 Cara Instalasi & Menjalankan Proyek di XAMPP

1. **Pastikan XAMPP Terinstal:**
   - Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel (pastikan versi PHP adalah 8.2 atau lebih baru).

2. **Letakkan Proyek ke Folder `htdocs`:**
   - Salin folder proyek ini ke dalam direktori `C:\xampp\htdocs\rekam-medis-gigi`.

3. **Buat Database dan Import Skema:**
   - Buka browser dan akses [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
   - Buat database baru dengan nama `db_rekam_medis_gigi`.
   - Pilih database tersebut, klik menu **Import**, lalu pilih file `database/schema.sql` dan klik **Go**.
   - (Opsional) Import juga file `database/seed.sql` untuk mengisi data awal (user admin dan dokter contoh).

4. **Konfigurasi URL Aplikasi:**
   - Periksa file `app/config/app.php` dan pastikan `base_url` sudah sesuai:
     ```php
     'base_url' => 'http://localhost/rekam-medis-gigi/public',
     ```

5. **Akses Aplikasi Melalui Browser:**
   - Buka browser dan akses: [http://localhost/rekam-medis-gigi/public/](http://localhost/rekam-medis-gigi/public/)
   - Login menggunakan akun bawaan dari `seed.sql`:
     - **Admin**: Username: `admin` | Password: `password123`
     - **Dokter 1**: Username: `drdinda` | Password: `password123`
     - **Dokter 2**: Username: `drfauzan` | Password: `password123`

---

## 🔒 Keamanan & Proteksi
- Menggunakan **PDO Prepared Statements** untuk mencegah SQL Injection.
- Pembersihan output menggunakan `htmlspecialchars()` untuk mencegah XSS.
- Proteksi folder internal (`app/`, `storage/`) dengan file `.htaccess` agar tidak dapat diakses langsung oleh browser.
- Sesi aman dengan `session_regenerate_id()` dan `httponly`.
