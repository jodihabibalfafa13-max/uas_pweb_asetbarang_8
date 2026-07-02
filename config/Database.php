<?php
/**
 * File: config/Database.php
 * Fungsi: Menangani koneksi ke database MySQL menggunakan PDO.
 * Menerapkan konsep OOP - Singleton Pattern, agar koneksi database
 * hanya dibuat sekali selama aplikasi berjalan (efisiensi resource).
 *
 * NIM   : 251011700378
 * Kategori Aplikasi : Data Aset Barang
 */

class Database
{
    // ------ Konfigurasi Database (sesuaikan dengan XAMPP/Laragon) ------
    private $host    = "localhost";
    private $dbname  = "uas_251011700378_asetbarang8";
    private $username = "root";
    private $password = ""; // default XAMPP kosong

    // Menyimpan instance tunggal (Singleton)
    private static $instance = null;

    // Menyimpan objek koneksi PDO
    private $connection;

    /**
     * Constructor bersifat private agar objek Database
     * tidak bisa dibuat langsung dari luar class (enkapsulasi).
     */
    private function __construct()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->username, $this->password);
            // Aktifkan mode error exception agar mudah di-debug
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    /**
     * Method static untuk mendapatkan instance tunggal dari class Database.
     * Jika belum ada instance, buat baru. Jika sudah ada, gunakan yang lama.
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Mengembalikan objek koneksi PDO agar bisa dipakai oleh Model lain.
     */
    public function getConnection()
    {
        return $this->connection;
    }
}
