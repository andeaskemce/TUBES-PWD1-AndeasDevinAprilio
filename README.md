# Tubes — Website Katalog Anime

Aplikasi katalog anime berbasis PHP OOP dan MySQL untuk tugas praktikum.

## Struktur proyek

```text
Tubes/
├── admin/       # Login dan CRUD administrator
├── aset/        # JavaScript
├── css/         # Stylesheet utama
├── db/          # SQL database
├── img/         # Poster anime
├── model/       # Koneksi, autentikasi, helper, header, footer
├── uploads/     # Lokasi file upload poster
├── .gitignore
├── README.md
├── index.php
├── katalog.php
├── detail.php
├── nonton.php
└── tentang.php
```

## Instalasi XAMPP

1. Salin folder `Tubes` ke `C:\\xampp\\htdocs\\Tubes`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `db/setup.sql`.
5. Periksa konfigurasi database di `model/Connection.php` (default XAMPP: host `localhost`, user `root`, password kosong).
6. Buka `http://localhost/Tubes/`.
7. Login administrator melalui `http://localhost/Tubes/admin/login.php`.

## Akun awal administrator

- Username: `admin`
- Password: `admin123`

Ganti password awal setelah login pertama untuk penggunaan di luar komputer lokal.

## Fitur

- Beranda dan katalog anime.
- Detail anime dan halaman pemutar.
- Login administrator berbasis session.
- CRUD anime: tambah, edit, dan hapus.
- Penyimpanan data menggunakan MySQL.
- Upload poster anime.

## Catatan

Video pada halaman nonton menggunakan URL embed yang disimpan pada data anime. Gunakan sumber video yang legal dan memiliki izin untuk ditayangkan.
