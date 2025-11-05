<?php
// index.php (di folder root)

if(!session_id()) {
    session_start();
}

// Panggil file konfigurasi
require_once 'app/config/config.php';

// Panggil file core
require_once 'app/core/App.php';
require_once 'app/core/Controller.php';
// Panggil DUA file core database yang BARU
require_once 'app/core/Database.php'; 
require_once 'app/core/QueryBuilder.php';

// ---- INI BAGIAN BARU ----
// Buat koneksi database secara static (sesuai M10 Halaman 7) [cite: 70]
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
Database::connect($dsn, DB_USER, DB_PASS);
// -------------------------

// Inisialisasi aplikasi
$app = new App;