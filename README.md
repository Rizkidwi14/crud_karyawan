# CRUD Karyawan

Aplikasi web sederhana untuk mengelola data karyawan, departemen, dan pengajuan cuti. Aplikasi dibuat dengan PHP dan MySQL dan berjalan dengan Apache melalui XAMPP.

## Fitur

- Melihat, mencari, dan memfilter data karyawan berdasarkan departemen
- Menambah, mengubah, dan menghapus data karyawan
- Melihat daftar pengajuan cuti
- Menambah pengajuan cuti
- Validasi data pada form

## Teknologi

- PHP
- MySQL/MariaDB
- Apache
- HTML dan CSS

## Persyaratan

- XAMPP atau paket Apache, PHP 5.6.40, dan MySQL/MariaDB
- Web browser

## Cara Menjalankan

### 1. Pindahkan atau ekstrak proyek

Letakkan folder proyek ini di dalam folder web XAMPP:

```text
C:\xampp\htdocs\crud_karyawan
```

### 2. Jalankan Apache dan MySQL

Buka **XAMPP Control Panel**, lalu klik **Start** pada layanan:

- Apache
- MySQL

### 3. Buat database

1. Buka `http://localhost/phpmyadmin`
2. Pilih tab **Import**
3. Pilih file `database.sql` dari folder
4. Klik **Go** atau **Import**

File `database.sql` akan membuat database `karyawan_db` beserta tabel dan data awal.

### 4. Sesuaikan koneksi database

Jika konfigurasi MySQL berbeda, ubah bagian berikut di `koneksi.php`:

```php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'karyawan_db';
```

Default XAMPP biasanya menggunakan user `root` tanpa password.

### 5. Buka aplikasi

Buka browser dan akses:

```text
http://localhost/crud_karyawan/
```

## Halaman Aplikasi

- `index.php` - daftar dan pencarian karyawan
- `tambah.php` - tambah karyawan
- `edit.php` - ubah data karyawan
- `hapus.php` - hapus data karyawan
- `cuti.php` - daftar pengajuan cuti
- `cuti_tambah.php` - tambah pengajuan cuti

## Struktur Direktori

```text
crud_karyawan/
|-- css/
|   `-- style.css
|-- index.php
|-- tambah.php
|-- edit.php
|-- hapus.php
|-- cuti.php
|-- cuti_tambah.php
|-- koneksi.php
|-- database.sql
`-- README.md
```
