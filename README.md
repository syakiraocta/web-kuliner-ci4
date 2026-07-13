# Sistem Informasi Geografis Wisata Kuliner - CodeIgniter 4

Proyek Tugas Akhir Pemrograman Web Lanjut untuk pemetaan dan manajemen data objek wisata kuliner secara interaktif.

## 👥 Anggota Tim
* Syakira Octa Fitria (@syakiraocta) - A11.2024.15816
* Azyumarda Azra (@mardazra) - A11.2024.16016
* Zaskya Maula Azni (@Azni29)- A11.2024.16037


---

## 🛠️ Langkah Instalasi & Jalankan Proyek

1. Clone Repository & Persiapan Folder
   $ git clone https://github.com/syakiraocta/web-kuliner-ci4.git
   $ cd web-kuliner-ci4

2. Instalasi Dependency (Vendor)
   $ composer install

3. Konfigurasi Environment
   * Salin file .env.example menjadi .env
   * Sesuaikan kredensial database pada file .env Anda.

4. Migrasi & Seeding Database
   $ php spark migrate
   $ php spark db:seed MainSeeder

5. Jalankan Server Lokal
   $ php spark serve
   Akses aplikasi melalui browser di URL: http://localhost:8080

---

## 🔐 Akun Demo Akses Sistem

Silakan gunakan akun di bawah ini untuk menguji hak akses sistem:

1. Role: Administrator
   * Username: admin
   * Password: admin123

2. Role: Kontributor / User
   * Username: (Gunakan username sesuai yang terdaftar di database)
   * Password: 123456

---
## 📸 Dokumentasi & Fitur Utama

### 1. Halaman Autentikasi & Validasi Rute Ketat
Tampilan login responsif menggunakan NiceAdmin template dengan session handling yang aman dari bypass URL.
![Halaman Login](screenshoot/Login_Page.png)

### 2. Dashboard Manajemen Konten (CRUD)
Fungsi manajemen penuh untuk menambah, melihat, mengubah, dan menghapus objek kuliner disertai dengan penanganan data yang dinamis.

* Tampilan Data Kuliner (Read):
![Read Data](screenshoot/CRUD/Read.png)

* Form Tambah Data Kuliner (Create):
![Create Data](screenshoot/CRUD/Create.png)

* Form Edit Data Kuliner (Update):
![Update Data](screenshoot/CRUD/Update.png)

* Fungsi Hapus Data Kuliner (Delete):
![Delete Data](screenshoot/CRUD/Delete.png)

### 3. Integrasi Peta Interaktif Leaflet.js
Fitur pemetaan koordinat otomatis via klik peta lokasi kuliner dan terintegrasi dengan Nominatim API OpenStreetMap.
![Peta Interaktif](screenshoot/Integrasi_Peta_Interaktif_Leaflet.js.png)
