<?php
/**
 * Kelas Database (Singleton & PDO Wrapper)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;
    private array $config;

    private function __construct() {
        $this->config = require __DIR__ . '/../config/database.php';
        
        $dsn = "mysql:host={$this->config['host']};dbname={$this->config['dbname']};charset={$this->config['charset']}";
        
        try {
            $this->connection = new PDO($dsn, $this->config['username'], $this->config['password'], $this->config['options']);
        } catch (\PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            die("<h1>Error Koneksi Database</h1><p>Aplikasi tidak dapat terhubung ke database. Silakan periksa file konfigurasi atau pastikan server database (MySQL) sudah berjalan.</p>");
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup() {
        throw new \Exception("Tidak diizinkan melakukan unserialize pada singleton Database.");
    }
}
