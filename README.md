Sistem Informasi Perpustakaan

Aplikasi perpustakaan berbasis web dengan PHP (PDO) dan MySQL. Pengunjung bisa mencari buku di katalog publik tanpa login. Petugas bisa mengelola buku dan anggota, mencatat peminjaman dan pengembalian, melihat riwayat, mencetak laporan, serta menambah akun petugas.

Kebutuhan
XAMPP atau Laragon (PHP 8 dan MySQL/MariaDB)
Browser
Instalasi di localhost
Ekstrak proyek, lalu salin folder perpustakaan ke:
XAMPP: C:\xampp\htdocs\
Laragon: C:\laragon\www\
Jalankan server:
XAMPP: buka XAMPP Control Panel, klik Start pada Apache dan MySQL.
Laragon: klik Start All.
Buka phpMyAdmin (http://localhost/phpmyadmin). Di Laragon, bisa juga memakai HeidiSQL lewat tombol Database.
Buat database bernama db_perpustakaan.
Pilih database tersebut, lalu impor database/db_perpustakaan.sql.
Buka http://localhost/perpustakaan/.

Koneksi bawaan memakai host localhost, user root, tanpa password. Jika pengaturan Anda berbeda, salin config/database.contoh.php menjadi config/database.php, lalu sesuaikan isinya.

Akun demo

Login petugas: http://localhost/perpustakaan/auth/login.php

Username	Password
admin	admin12345
