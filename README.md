# FPM Integrated Management

Sistem manajemen internal PT Fajar Perkasa Mandiri.

## Teknologi
- PHP 8.2+
- MySQL 8+
- Antarmuka responsif, dirancang mobile-first
- Pengembangan lokal melalui Laragon
- Target deployment ke hosting/VPS agar dapat diakses melalui internet

## Tahap pengembangan
1. Fondasi aplikasi dan database.
2. Modul keuangan outlet: pemasukan, HPP, beban operasional, dan hasil bersih.
3. Laporan harian, bulanan, dan per outlet.
4. Login, hak akses pengguna, dan audit aktivitas.
5. Modul operasional FPM lainnya.

## Menjalankan secara lokal
1. Salin proyek ke `C:\laragon\www\FPM-Integrated-Management`.
2. Jalankan Apache dan MySQL melalui Laragon.
3. Impor `database/schema.sql` melalui phpMyAdmin.
4. Salin `config/database.example.php` menjadi `config/database.php` dan sesuaikan kredensial.
5. Buka `http://localhost/FPM-Integrated-Management`.

## Deployment online
Aplikasi belum dipublikasikan. Sebelum online, siapkan hosting yang mendukung PHP dan MySQL, domain/subdomain, HTTPS, konfigurasi rahasia di luar repository, autentikasi, hak akses, backup database, dan pengujian keamanan.

Jangan commit kredensial atau data keuangan asli ke repository.
