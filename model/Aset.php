<?php
/**
 * File: model/Aset.php
 * Fungsi: Model utama aplikasi -> mengelola data ASET BARANG
 * (kategori aplikasi sesuai NIM 251011700378, digit terakhir 8).
 *
 * Menerapkan:
 * - Inheritance   : extends Model
 * - Polymorphism  : mengimplementasikan interface Crudable dengan caranya sendiri
 * - Encapsulation : properti private + getter/setter
 * - Abstraction   : mengimplementasikan validate() dari parent abstrak
 */

require_once __DIR__ . '/Model.php';

class Aset extends Model implements Crudable
{
    private $table = 'aset_barang';

    // Properti entitas Aset (Enkapsulasi)
    private $id;
    private $kode_aset;
    private $nama_aset;
    private $kategori;
    private $lokasi;
    private $kondisi;
    private $jumlah;
    private $tanggal_perolehan;
    private $nilai_aset;
    private $foto;

    // ---------------- Getter (Enkapsulasi) ----------------
    public function getId() { return $this->id; }
    public function getKodeAset() { return $this->kode_aset; }
    public function getNamaAset() { return $this->nama_aset; }

    /**
     * Implementasi validate() (Abstraction dari Model).
     * Memvalidasi input form tambah/edit data aset.
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['kode_aset'])) {
            $errors[] = "Kode aset wajib diisi.";
        }
        if (empty($data['nama_aset'])) {
            $errors[] = "Nama aset wajib diisi.";
        }
        if (empty($data['kategori'])) {
            $errors[] = "Kategori aset wajib diisi.";
        }
        if (empty($data['lokasi'])) {
            $errors[] = "Lokasi aset wajib diisi.";
        }
        if (!in_array($data['kondisi'] ?? '', ['Baik', 'Rusak Ringan', 'Rusak Berat'])) {
            $errors[] = "Kondisi aset tidak valid.";
        }
        if (!isset($data['jumlah']) || !is_numeric($data['jumlah']) || (int)$data['jumlah'] < 1) {
            $errors[] = "Jumlah aset harus berupa angka lebih dari 0.";
        }
        if (empty($data['tanggal_perolehan'])) {
            $errors[] = "Tanggal perolehan wajib diisi.";
        }
        if (!isset($data['nilai_aset']) || !is_numeric($data['nilai_aset']) || (float)$data['nilai_aset'] < 0) {
            $errors[] = "Nilai aset harus berupa angka.";
        }

        return $errors;
    }

    /**
     * Validasi khusus file foto/dokumen upload.
     * Mengecek ekstensi dan ukuran file (maks 2MB, hanya jpg/jpeg/png).
     */
    public function validateUpload(array $file): array
    {
        $errors = [];
        $allowedExt = ['jpg', 'jpeg', 'png'];
        $maxSize = 2 * 1024 * 1024; // 2 MB

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return $errors; // foto opsional saat edit
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Terjadi kesalahan saat upload file.";
            return $errors;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt)) {
            $errors[] = "Format file harus jpg, jpeg, atau png.";
        }
        if ($file['size'] > $maxSize) {
            $errors[] = "Ukuran file maksimal 2MB.";
        }

        return $errors;
    }

    /**
     * Menyimpan file upload ke folder uploads/ dengan nama unik.
     */
    public function uploadFoto(array $file): ?string
    {
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'aset_' . uniqid() . '.' . $ext;
        $target = __DIR__ . '/../uploads/' . $filename;
        move_uploaded_file($file['tmp_name'], $target);
        return $filename;
    }

    // ================== IMPLEMENTASI CRUDABLE ==================

    /** CREATE - Menambah data aset baru */
    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} 
             (id, kode_aset, nama_aset, kategori, lokasi, kondisi, jumlah, tanggal_perolehan, nilai_aset, foto, created_at)
             VALUES (:id, :kode_aset, :nama_aset, :kategori, :lokasi, :kondisi, :jumlah, :tanggal_perolehan, :nilai_aset, :foto, NOW())"
        );
        return $stmt->execute([
            ':id'                => $data['id'],
            ':kode_aset'         => $data['kode_aset'],
            ':nama_aset'         => $data['nama_aset'],
            ':kategori'          => $data['kategori'],
            ':lokasi'            => $data['lokasi'],
            ':kondisi'           => $data['kondisi'],
            ':jumlah'            => $data['jumlah'],
            ':tanggal_perolehan' => $data['tanggal_perolehan'],
            ':nilai_aset'        => $data['nilai_aset'],
            ':foto'              => $data['foto'] ?? null,
        ]);
    }

    /** READ ALL - Menampilkan semua data, mendukung fitur pencarian (searching) */
    public function readAll(string $keyword = '')
    {
        if ($keyword !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM {$this->table} 
                 WHERE kode_aset LIKE :kw OR nama_aset LIKE :kw OR kategori LIKE :kw OR lokasi LIKE :kw
                 ORDER BY created_at DESC"
            );
            $stmt->execute([':kw' => "%{$keyword}%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        }
        return $stmt->fetchAll();
    }

    /** READ BY ID - Mengambil satu data aset berdasarkan id (untuk form edit) */
    public function readById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** UPDATE - Memperbarui data aset */
    public function update($id, array $data)
    {
        $sql = "UPDATE {$this->table} SET 
                    kode_aset = :kode_aset, 
                    nama_aset = :nama_aset, 
                    kategori = :kategori, 
                    lokasi = :lokasi, 
                    kondisi = :kondisi, 
                    jumlah = :jumlah, 
                    tanggal_perolehan = :tanggal_perolehan, 
                    nilai_aset = :nilai_aset";

        // Foto hanya diupdate jika ada file baru diupload
        if (!empty($data['foto'])) {
            $sql .= ", foto = :foto";
        }
        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':id'                => $id,
            ':kode_aset'         => $data['kode_aset'],
            ':nama_aset'         => $data['nama_aset'],
            ':kategori'          => $data['kategori'],
            ':lokasi'            => $data['lokasi'],
            ':kondisi'           => $data['kondisi'],
            ':jumlah'            => $data['jumlah'],
            ':tanggal_perolehan' => $data['tanggal_perolehan'],
            ':nilai_aset'        => $data['nilai_aset'],
        ];
        if (!empty($data['foto'])) {
            $params[':foto'] = $data['foto'];
        }

        return $stmt->execute($params);
    }

    /** DELETE - Menghapus data aset */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Menghitung jumlah total record (untuk dashboard) */
    public function countAll()
    {
        return $this->db->query("SELECT COUNT(*) as total FROM {$this->table}")->fetch()['total'];
    }

    /** Data untuk filter laporan berdasarkan kondisi & rentang tanggal */
    public function readForReport($kondisi = '', $dari = '', $sampai = '')
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if ($kondisi !== '') {
            $sql .= " AND kondisi = :kondisi";
            $params[':kondisi'] = $kondisi;
        }
        if ($dari !== '' && $sampai !== '') {
            $sql .= " AND tanggal_perolehan BETWEEN :dari AND :sampai";
            $params[':dari'] = $dari;
            $params[':sampai'] = $sampai;
        }
        $sql .= " ORDER BY tanggal_perolehan ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
