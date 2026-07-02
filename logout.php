<?php
/**
 * File: logout.php
 * Fungsi: Menghancurkan session lalu mengarahkan kembali ke halaman login.
 */
require_once __DIR__ . '/controller/AuthController.php';

$auth = new AuthController();
$auth->handleLogout();

header('Location: login.php');
exit;
