<?php
// Konfigurasi database untuk PHP 5.4 menggunakan ekstensi mysql_*
// Sesuaikan saat informasi database diberikan.
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'karyawan_db';

$koneksi = @mysql_connect($host, $user, $password);
if (!$koneksi) {
    die('Koneksi MySQL gagal: ' . mysql_error());
}

if (!mysql_select_db($database, $koneksi)) {
    die('Database tidak dapat dibuka: ' . mysql_error($koneksi));
}

mysql_set_charset('utf8', $koneksi);
