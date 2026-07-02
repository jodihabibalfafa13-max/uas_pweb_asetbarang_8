# SIMASET — UAS Pemrograman Web II
**Nama Project:** `uas_251011700378_asetbarang`
**NIM:** 251011700378 (digit terakhir **8** → kategori **Data Aset Barang**)
**Stack:** PHP Native (OOP, MVC manual) + MySQL (PDO)

---

## 1. Cara Menjalankan

1. Install **XAMPP** / **Laragon**, aktifkan Apache & MySQL.
2. Copy folder `uas_251011700378_asetbarang` ke `htdocs/` (XAMPP) atau `www/` (Laragon).
3. Buka **phpMyAdmin**, import file `database.sql` (ini otomatis membuat database
   `uas_251011700378_asetbarang`, tabel `users` & `aset_barang`, plus 5 baris data contoh
   — baris pertama `id` sudah diisi NIM `251011700378` sesuai ketentuan soal).
4. Cek kredensial database di `config/Database.php` (default XAMPP: user `root`, password kosong).
5. Buka browser: `http://localhost/uas_251011700378_asetbarang/`
6. Registrasi akun baru di halaman **Registrasi**, lalu login.

## 2. Struktur Folder (Konsep MVC + OOP)

```
config/       -> Koneksi database (Database.php - Singleton Pattern)
model/        -> Class untuk query & interaksi ke database
  Model.php       (abstract class + interface Crudable -> Abstraksi)
  User.php        (extends Model -> Login/Registrasi, Inheritance & Enkapsulasi)
  Aset.php        (extends Model, implements Crudable -> Polimorfisme)
controller/   -> Logika aplikasi, menjembatani model & view
  AuthController.php   (login, registrasi, session management)
  AsetController.php   (CRUD, searching, validasi, upload)
view/         -> Tampilan (HTML dicampur PHP untuk output)
  layout/header.php, footer.php  (sidebar bersama)
  login.php disimpan di root karena juga sekaligus jadi halaman awal
vendor/fpdf/MiniPDF.php -> Library PDF generator mandiri (tanpa dependency internet)
uploads/      -> Folder penyimpanan foto aset hasil upload
assets/css/style.css -> Desain tema "Gudang Aset" (slate + amber)
database.sql  -> Skema database + data contoh
```

Halaman-halaman utama di root (`login.php`, `dashboard.php`, `aset.php`, dst) berperan
sebagai **front controller** tiap fitur: menerima request, memanggil Controller, lalu
me-render View yang sesuai.

## 3. Pemetaan Jawaban terhadap 5 Soal UAS

| No | Soal | Implementasi di Project |
|----|------|--------------------------|
| 1 | Login, Registrasi & Session Management | `model/User.php`, `controller/AuthController.php`, `login.php`, `register.php`, `logout.php`. Password di-hash `password_hash()`/`password_verify()`. Session dicek lewat `AuthController::requireLogin()` di setiap halaman terproteksi. |
| 2 | CRUD Data & Searching | `model/Aset.php` (implements interface `Crudable`), `controller/AsetController.php`, `aset.php` (list+search), `aset_form.php` (create/update), `aset_hapus.php` (delete). Search pakai `LIKE` di query SQL (`readAll($keyword)`). |
| 3 | Report Data (PDF/Excel) | `laporan.php` (filter kondisi & tanggal), `export_pdf.php` (pakai `vendor/fpdf/MiniPDF.php` — PDF generator mandiri), `export_excel.php` (teknik HTML table dengan header `application/vnd.ms-excel`, dibuka native oleh Excel). |
| 4 | Konsep OOP | Lihat bagian **4** di bawah — Enkapsulasi, Inheritance, Abstraksi, Polimorfisme dijelaskan per file. |
| 5 | Validasi Data & Upload File | Method `validate()` di `User.php`/`Aset.php` (validasi field wajib, format, angka). Method `validateUpload()` & `uploadFoto()` di `Aset.php` (validasi ekstensi jpg/jpeg/png & ukuran maks 2MB sebelum file dipindahkan ke folder `uploads/`). |

## 4. Penjelasan Konsep OOP yang Diterapkan

- **Enkapsulasi**: properti seperti `$username`, `$password` pada `User`, dan
  `$kode_aset`, `$nilai_aset` pada `Aset` dideklarasikan `private`, hanya bisa diakses
  lewat getter/setter — melindungi data dari perubahan langsung dari luar class.
- **Inheritance (Pewarisan)**: `User extends Model` dan `Aset extends Model`. Class
  `Model` (abstrak) menyediakan koneksi database (`$this->db`) yang otomatis diwarisi
  ke class anak, sehingga tidak perlu menulis ulang kode koneksi di setiap model.
- **Abstraksi**: `Model` adalah `abstract class` dengan method abstrak `validate()`
  yang WAJIB diimplementasikan setiap class turunan dengan caranya sendiri. Interface
  `Crudable` mendefinisikan "kontrak" method (`create`, `readAll`, `readById`, `update`,
  `delete`) tanpa menentukan detail implementasinya.
- **Polimorfisme**: Class `Aset` mengimplementasikan `Crudable` dengan logic query yang
  spesifik untuk tabel `aset_barang`. Jika di masa depan dibuat class lain yang juga
  `implements Crudable` (misal `Karyawan`), setiap class bisa punya cara kerja `create()`
  atau `delete()` yang berbeda meski dipanggil dengan nama method yang sama.

## 5. Catatan Keamanan & Validasi

- Semua query database memakai **Prepared Statement (PDO)** untuk mencegah SQL Injection.
- Semua output ke HTML memakai `htmlspecialchars()` untuk mencegah XSS.
- Password disimpan dalam bentuk **hash bcrypt**, tidak pernah plain text.
- Upload file dibatasi tipe (`jpg`, `jpeg`, `png`) dan ukuran (maks 2MB).

## 6. Yang Perlu Anda Lengkapi Sebelum Dikumpulkan

Sesuai format pengumpulan UAS (**PDF berisi kode lengkap + screenshot hasil program +
penjelasan**), silakan:
1. Jalankan project ini di XAMPP/Laragon lokal Anda.
2. Ambil screenshot: halaman login, registrasi, dashboard, daftar data (+searching),
   form tambah/edit, hasil export PDF, hasil export Excel.
3. Sesuaikan tampilan/warna/tema sedikit agar berbeda dari mahasiswa lain (ketentuan soal),
   misalnya ganti warna aksen di `assets/css/style.css` (`--clr-accent`) atau ubah kategori
   field pada `Aset.php` bila ingin menambah kolom.
4. Susun semuanya ke dalam satu PDF dengan nama file: `UAS_PW2_251011700378_SAMSO_SUPRIYATNA.pdf`.
