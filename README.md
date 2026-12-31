# FlipPlay API

## Deskripsi Proyek
FlipPlay adalah aplikasi RESTful API berbasis Laravel yang dikembangkan selama Praktikum Pemrograman Web. Proyek ini menyediakan sistem manajemen konten beserta autentikasi pengguna dan pengaturan hak akses (role-based access control) menggunakan JWT.

## Cara Instalasi & Menjalankan Proyek
1. Clone repository ini:
   git clone [link-repo-github-kamu-nanti]
2. Masuk ke folder proyek:
   cd flipplay-api
3. Instal dependensi:
   composer install
4. Konfigurasi environment:
   - Duplikat file .env.example menjadi .env.
   - Atur koneksi database (DB_DATABASE, DB_USERNAME, DB_PASSWORD) di dalam file .env.
   - Jalankan perintah: php artisan key:generate dan php artisan jwt:secret
5. Jalankan migrasi & seeder database:
   php artisan migrate --seed
6. Jalankan server lokal:
   php artisan serve

## Fitur yang Sudah Diimplementasikan
- Autentikasi (JWT): Pengguna dapat melakukan register, login, dan logout melalui endpoint yang tersedia di AuthController.
- Role-Based Access Control (Middleware): Pembatasan hak akses endpoint berdasarkan peran (role) pengguna menggunakan middleware CheckRole.
- Manajemen Konten: Pengguna yang memiliki akses dapat mengelola data konten melalui endpoint yang tersedia di ContentController dan diformat dengan ContentResource.