<?php
/**
 * File: aset_hapus.php
 * Fungsi: Memproses penghapusan data aset (DELETE) berdasarkan id.
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';

AuthController::requireLogin();

$asetController = new AsetController();

if (isset($_GET['id'])) {
    $asetController->remove($_GET['id']);
}

header('Location: aset.php?msg=deleted');
exit;
