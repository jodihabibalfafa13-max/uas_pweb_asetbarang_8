<?php
/**
 * File: controller/AsetController.php
 * Fungsi: Menjembatani View dan Model untuk fitur CRUD, Searching,
 * Upload File, dan Validasi Data Aset Barang.
 */

require_once __DIR__ . '/../model/Aset.php';

class AsetController
{
    private $asetModel;

    public function __construct()
    {
        $this->asetModel = new Aset();
    }

    public function getAll($keyword = '')
    {
        return $this->asetModel->readAll($keyword);
    }

    public function getById($id)
    {
        return $this->asetModel->readById($id);
    }

    public function countAll()
    {
        return $this->asetModel->countAll();
    }

    /**
     * Menangani proses tambah data, termasuk validasi form dan validasi upload foto.
     */
    public function store(array $post, array $file)
    {
        $errors = $this->asetModel->validate($post);
        $errors = array_merge($errors, $this->asetModel->validateUpload($file));

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $foto = $this->asetModel->uploadFoto($file);

        $ok = $this->asetModel->create([
            'id'                => $post['id'],
            'kode_aset'         => $post['kode_aset'],
            'nama_aset'         => $post['nama_aset'],
            'kategori'          => $post['kategori'],
            'lokasi'            => $post['lokasi'],
            'kondisi'           => $post['kondisi'],
            'jumlah'            => $post['jumlah'],
            'tanggal_perolehan' => $post['tanggal_perolehan'],
            'nilai_aset'        => $post['nilai_aset'],
            'foto'              => $foto,
        ]);

        return ['success' => $ok];
    }

    /**
     * Menangani proses update data.
     */
    public function change($id, array $post, array $file)
    {
        $errors = $this->asetModel->validate($post);
        $errors = array_merge($errors, $this->asetModel->validateUpload($file));

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $foto = $this->asetModel->uploadFoto($file); // null jika tidak upload foto baru

        $ok = $this->asetModel->update($id, [
            'kode_aset'         => $post['kode_aset'],
            'nama_aset'         => $post['nama_aset'],
            'kategori'          => $post['kategori'],
            'lokasi'            => $post['lokasi'],
            'kondisi'           => $post['kondisi'],
            'jumlah'            => $post['jumlah'],
            'tanggal_perolehan' => $post['tanggal_perolehan'],
            'nilai_aset'        => $post['nilai_aset'],
            'foto'              => $foto,
        ]);

        return ['success' => $ok];
    }

    public function remove($id)
    {
        return $this->asetModel->delete($id);
    }

    public function getForReport($kondisi = '', $dari = '', $sampai = '')
    {
        return $this->asetModel->readForReport($kondisi, $dari, $sampai);
    }
}
