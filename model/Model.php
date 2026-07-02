<?php
/**
 * File: model/Model.php
 * Fungsi: Kelas abstrak dasar (Abstraction) yang menyediakan koneksi
 * database untuk semua model turunan (Inheritance).
 * Semua model (User, Aset) akan meng-extend class ini.
 */

require_once __DIR__ . '/../config/Database.php';

abstract class Model
{
    // 'protected' -> hanya bisa diakses oleh class ini dan class turunannya (enkapsulasi)
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Method abstrak yang WAJIB diimplementasikan oleh setiap class turunan.
     * Ini adalah contoh penerapan Abstraksi dalam OOP.
     */
    abstract public function validate(array $data): array; // mengembalikan array pesan error
}

/**
 * Interface Crudable
 * Mendefinisikan kontrak method yang wajib dimiliki setiap model
 * yang mendukung operasi CRUD (Create, Read, Update, Delete).
 * Ini adalah contoh penerapan Abstraksi & Polimorfisme (setiap class
 * bisa mengimplementasikan method ini dengan caranya masing-masing).
 */
interface Crudable
{
    public function create(array $data);
    public function readAll(string $keyword = '');
    public function readById($id);
    public function update($id, array $data);
    public function delete($id);
}
