# JeWePe Wedding Organizer

Website Wedding Organizer JeWePe yang dibuat menggunakan PHP native dengan database MySQL.

## Fitur

- **Halaman Utama**: Menampilkan informasi wedding organizer dan paket unggulan
- **Katalog Paket**: Menampilkan semua paket wedding yang tersedia
- **Detail Paket**: Informasi lengkap paket dan form pemesanan
- **Sistem Login/Register**: Untuk user dan admin
- **Dashboard Admin**: Kelola paket dan pesanan
- **Manajemen Pesanan**: User dapat melihat status pesanan mereka
- **Halaman Tentang Kami**: Informasi tentang perusahaan

## Struktur Database

Database menggunakan 4 tabel utama:
- `tb_user`: Data pengguna dan admin
- `tb_catalogues`: Data paket wedding
- `tb_order`: Data pesanan
- `tb_setting`: Pengaturan website (opsional)

## Instalasi

1. Import database SQL yang telah disediakan
2. Konfigurasi database di `config/database.php`
3. Jalankan `setup_database.php` untuk membuat data demo
4. Akses website melalui browser

## Login Demo

**Admin:**
- Username: admin
- Password: admin123

**User:**
- Username: user  
- Password: user123

## Teknologi

- PHP Native
- MySQL/MariaDB
- Bootstrap 5
- Font Awesome
- JavaScript

## Struktur Folder

```
/
├── admin/              # Panel admin
├── assets/             # CSS, JS, images
├── config/             # Konfigurasi database
├── includes/           # Header dan footer
├── uploads/            # Upload gambar
├── index.php           # Halaman utama
├── login.php           # Halaman login
├── register.php        # Halaman registrasi
├── packages.php        # Katalog paket
├── package-detail.php  # Detail paket
├── about.php           # Tentang kami
├── my-orders.php       # Pesanan user
└── logout.php          # Logout
```

## Fitur Admin

- Dashboard dengan statistik
- Kelola paket wedding (CRUD)
- Kelola pesanan (approve/reject)
- Upload gambar paket

## Fitur User

- Registrasi dan login
- Lihat katalog paket
- Pesan paket wedding
- Lihat status pesanan