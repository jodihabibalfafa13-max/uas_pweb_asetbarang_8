<?php
/**
 * File: controller/AuthController.php
 * Fungsi: Logika aplikasi untuk Login, Registrasi, Logout, dan Session Management.
 */

require_once __DIR__ . '/../model/User.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /** Mengecek apakah session aktif, jika tidak redirect ke login (Session Management) */
    public static function requireLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }
    }

    /** Memproses form registrasi */
    public function handleRegister(array $post)
    {
        $errors = $this->userModel->validate($post);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->userModel->setNamaLengkap($post['nama_lengkap']);
        $this->userModel->setUsername($post['username']);

        $result = $this->userModel->register([
            'nama_lengkap' => $post['nama_lengkap'],
            'username'     => $post['username'],
            'password'     => $post['password'],
        ]);

        if (!$result['success']) {
            return ['success' => false, 'errors' => [$result['message']]];
        }

        return ['success' => true, 'message' => $result['message']];
    }

    /** Memproses form login dan membuat session */
    public function handleLogin(array $post)
    {
        if (empty($post['username']) || empty($post['password'])) {
            return ['success' => false, 'message' => 'Username dan password wajib diisi.'];
        }

        $result = $this->userModel->login($post['username'], $post['password']);

        if (!$result['success']) {
            return $result;
        }

        // Set session setelah login berhasil
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id']       = $result['user']['id'];
        $_SESSION['username']      = $result['user']['username'];
        $_SESSION['nama_lengkap']  = $result['user']['nama_lengkap'];
        $_SESSION['login_time']    = time();

        return ['success' => true];
    }

    /** Menghancurkan session (logout) */
    public function handleLogout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
    }
}
