# 🖥️ Website Monitoring Perangkat Pelanggan - GraPARI Telkomsel

[![Laravel Version](https://img.shields.io/badge/Laravel-v12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-v5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

Aplikasi berbasis web untuk memonitoring status dan jenis perangkat pelanggan secara *real-time* di GraPARI Telkomsel. Proyek ini dibangun menggunakan **Laravel** dengan sistem manajemen hak akses (*Role-Based Access Control*) antara Admin dan User biasa.

---

## ✨ Fitur Utama

### 🔒 Autentikasi & Hak Akses (RBAC)
* **Halaman Login Kustom:** Tampilan login interaktif bertema GraPARI dengan maskot Veronika.
* **Role Admin:** Memiliki akses penuh ke Dashboard, Grafik, Kelola Data (CRUD Perangkat), dan Kelola Akun User.
* **Role User Biasa:** Hanya memiliki hak akses untuk melihat **Data Perangkat** dan melakukan **Tambah Perangkat**. Jika mencoba mengakses halaman admin, sistem otomatis menolak.

### 📊 Dashboard & Grafik Dinamis
* **Grafik Berdasarkan Status:** Menampilkan visualisasi jumlah perangkat berstatus `OK` dan `NO OK` menggunakan Chart.js.
* **Grafik Berdasarkan Jenis Perangkat:** Secara otomatis mengelompokkan (*grouping*) dan menghitung jumlah tiap jenis perangkat langsung secara dinamis dari database tanpa *hardcode*.

### 📦 Manajemen Data & Export
* **CRUD Data Perangkat:** Manajemen data inventaris perangkat (Hanya Admin).
* **Export Excel:** Mengunduh seluruh data perangkat langsung ke format `.xlsx` dengan satu klik.

---

## 📂 Struktur Rute Utama (Routing)

Sistem pengamanan rute menggunakan validasi langsung via Closure di `routes/web.php` untuk memastikan keamanan data:

* **Guest Routes:** `/login`
* **Protected Routes (Semua Role):** `/data-perangkat`, `/tambah-perangkat`, `/download-excel`, `/logout`
* **Admin Only Routes:** `/dashboard`, `/kelola-data`, `/kelola-akun`, `/perangkat/{no}/edit`

---

## 🚀 Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

### 1. Kloning Repositori
```bash
git clone [https://github.com/username-anda/nama-repo-anda.git](https://github.com/username-anda/nama-repo-anda.git)
cd nama-repo-anda
