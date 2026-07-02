<?php
/**
 * File: model/User.php
 * Fungsi: Model untuk tabel `users`. Menangani registrasi, login,
 * dan pengecekan username.
 * Menerapkan Inheritance -> class User extends class Model (abstrak).
 */

require_once __DIR__ . '/Model.php';

class User extends Model
{
    // Properti disembunyikan (private) -> Enkapsulasi
    private $id;
    private $username;
    private $nama_lengkap;
    private $password;

    // ---------------- Getter & Setter (Enkapsulasi) ----------------
    public function getId() { return $this->id; }
    public function getUsername() { return $this->username; }
    public function getNamaLengkap() { return $this->nama_lengkap; }

    public function setUsername($username) { $this->username = trim($username); }
    public function setNamaLengkap($nama) { $this->nama_lengkap = trim($nama); }
    public function setPassword($password) { $this->password = $password; }

    /**
     * Implementasi method abstrak validate() dari parent class Model.
     * Memvalidasi data registrasi.
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['nama_lengkap'])) {
            $errors[] = "Nama lengkap wajib diisi.";
        }

        if (empty($data['username'])) {
            $errors[] = "Username wajib diisi.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $data['username'])) {
            $errors[] = "Username 4-20 karakter, hanya huruf/angka/underscore.";
        }

        if (empty($data['password'])) {
            $errors[] = "Password wajib diisi.";
        } elseif (strlen($data['password']) < 6) {
            $errors[] = "Password minimal 6 karakter.";
        }

        if (($data['password'] ?? '') !== ($data['konfirmasi_password'] ?? '')) {
            $errors[] = "Konfirmasi password tidak sama.";
        }

        return $errors;
    }

    /**
     * Mendaftarkan user baru. Password di-hash dengan bcrypt (password_hash).
     */
    public function register(array $data)
    {
        // Cek apakah username sudah dipakai
        if ($this->findByUsername($data['username'])) {
            return ['success' => false, 'message' => 'Username sudah terdaftar, gunakan username lain.'];
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (nama_lengkap, username, password, created_at) 
             VALUES (:nama_lengkap, :username, :password, NOW())"
        );
        $stmt->execute([
            ':nama_lengkap' => $data['nama_lengkap'],
            ':username'     => $data['username'],
            ':password'     => $hashedPassword,
        ]);

        return ['success' => true, 'message' => 'Registrasi berhasil, silakan login.'];
    }

    /**
     * Proses login: cek username lalu verifikasi password dengan password_verify.
     */
    public function login($username, $password)
    {
        $user = $this->findByUsername($username);

        if (!$user) {
            return ['success' => false, 'message' => 'Username tidak ditemukan.'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Password salah.'];
        }

        return ['success' => true, 'user' => $user];
    }

    /**
     * Mencari user berdasarkan username. Menggunakan prepared statement
     * untuk mencegah SQL Injection.
     */
    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }
}
