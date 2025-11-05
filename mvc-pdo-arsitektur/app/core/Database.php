<?php
/*
 * Class Database (Singleton Connection)
 * Sesuai dengan materi M10 - Halaman 4
 * Tugasnya hanya membuat dan membagikan satu koneksi PDO.
 */
class Database
{
    private static ?PDO $connection = null;
    
    // Private constructor agar tidak bisa dibuat instance baru
    private function __construct() {}

    // Fungsi static untuk melakukan koneksi
    public static function connect(string $dsn, string $username, string $password): void
    {
        if (self::$connection === null) {
            try {
                self::$connection = new PDO($dsn, $username, $password);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Koneksi gagal: " . $e->getMessage());
            }
        }
    }

    // Fungsi static untuk mengambil koneksi yang sudah ada
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            throw new Exception("Database connection not established. Panggil Database::connect() dulu.");
        }
        return self::$connection;
    }
}