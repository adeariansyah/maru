<?php
date_default_timezone_set('Asia/Jakarta');

class Database {
    // konfigurasi database
    private static $host = "localhost";
    private static $dbname = "db_maru";
    private static $username = "root";
    private static $password = "";
    private static $charset = "utf8mb4";
    
    private static $conn = NULL;

    public static function getConnection() {
        if (is_null(self::$conn)) {
            $dsn = "mysql:host=" . self::$host
                . ";dbname=" . self::$dbname
                . ";charset=" . self::$charset . ";";

            $option = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conn = new PDO($dsn, self::$username, self::$password, $option);
            } catch (PDOException $e) {
                echo "Koneksi ke database gagal: " . $e->getMessage();
                die();
            }
        }
        return self::$conn;
    }
}