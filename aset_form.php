<?php
/**
 * File: aset_form.php
 * Fungsi: Menampilkan & memproses form Tambah dan Edit data aset.
 * Mode ditentukan oleh keberadaan parameter GET 'id'.
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';

AuthController::requireLogin();

$asetController = new AsetController();
$editId = $_GET['id'] ?? null;
$data = null;
$errors = [];
$isEdit = false;

if ($editId) {
    $data = $asetController->getById($editId);
    if ($data) {
        $isEdit = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['foto'] ?? ['error' => UPLOAD_ERR_NO_FILE, 'name' => '', 'tmp_name' => '', 'size' => 0];

    if (!empty($_POST['is_edit']) && $_POST['is_edit'] === '1') {
        // ---- Mode UPDATE ----
        $result = $asetController->change($_POST['id'], $_POST, $file);
        if ($result['success']) {
            header('Location: aset.php?msg=updated');
            exit;
        } else {
            $errors = $result['errors'];
            $data = $_POST; // supaya form tetap terisi dengan input terakhir
            $isEdit = true;
        }
    } else {
        // ---- Mode CREATE ----
        // Baris pertama data harus id = NIM mahasiswa (ketentuan soal).
        // Untuk baris berikutnya id dibuat otomatis dari kode aset + timestamp.
        if (empty($_POST['id'])) {
            $_POST['id'] = ($asetController->countAll() === 0)
                ? '251011700378' // NIM mahasiswa untuk baris pertama
                : 'AB' . time();
        }
        $result = $asetController->store($_POST, $file);
        if ($result['success']) {
            header('Location: aset.php?msg=created');
            exit;
        } else {
            $errors = $result['errors'];
            $data = $_POST;
        }
    }
}

$activeMenu = $isEdit ? 'aset' : 'tambah';
$pageTitle = $isEdit ? 'Edit Aset' : 'Tambah Aset';
require __DIR__ . '/view/aset_form.php';
