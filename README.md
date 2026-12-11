# Aplikasi Manajemen Data Aset - RS AMC Muhammadiyah

Aplikasi web sederhana berbasis **CodeIgniter 4** (arsitektur MVC) untuk mengelola inventaris dan kondisi aset Rumah Sakit AMC Muhammadiyah.

## Alur Aplikasi

Aplikasi berjalan menggunakan pola **MVC (Model - View - Controller)**:
`Request User` -> `Routes` -> `AsetController` -> `Model (Aset)` <-> `Database (tabel aset)` -> `Views`

### 1. Menampilkan Daftar Aset (Read)
- Pengguna mengakses halaman utama (`/` atau `/aset`).
- `AsetController::index()` mengambil seluruh data aset melalui model `Aset` (`findAll()`).
- Data dikirim dan ditampilkan dalam bentuk tabel pada view `app/Views/aset/index.php` lengkap dengan indikator warna kondisi (*Baik* / *Rusak*).

### 2. Menambah Data Aset (Create)
- Pengguna klik tombol **+ Tambah Aset** (`/aset/create`) untuk membuka form input (`app/Views/aset/create.php`).
- Saat form dikirim (`POST /aset/store`), `AsetController::store()` melakukan validasi input (`kode_aset`, `nama_aset`, `lokasi`, `kondisi`).
  - **Jika gagal**: Kembali ke form dengan input sebelumnya dan pesan error validasi.
  - **Jika valid**: Data disimpan ke tabel `aset`, lalu redirect ke `/aset` dengan notifikasi sukses (*flashdata*).

### 3. Mengubah Data Aset (Update)
- Pengguna klik tombol **Edit** pada baris aset (`/aset/edit/{id}`).
- `AsetController::edit($id)` mencari data aset di database:
  - Jika data tidak ditemukan, pengguna dikembalikan ke `/aset` dengan pesan error.
  - Jika ditemukan, data ditampilkan pada form edit (`app/Views/aset/edit.php`).
- Saat perubahan disimpan (`POST /aset/update/{id}`), controller memvalidasi ulang input, memperbarui data di database, lalu redirect ke `/aset` dengan pesan sukses.

### 4. Menghapus Data Aset (Delete)
- Pengguna klik tombol **Hapus** dan menyetujui dialog konfirmasi.
- Form mengirimkan request `POST /aset/delete/{id}` (dilengkapi token CSRF).
- `AsetController::delete($id)` menghapus data dari tabel `aset` berdasarkan `id`, lalu redirect ke `/aset` dengan notifikasi berhasil dihapus.

---

## Ringkasan Routing

| Method | Endpoint | Controller Method | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/` atau `/aset` | `AsetController::index` | Menampilkan daftar semua aset |
| `GET` | `/aset/create` | `AsetController::create` | Menampilkan form tambah aset |
| `POST` | `/aset/store` | `AsetController::store` | Validasi & simpan aset baru |
| `GET` | `/aset/edit/(:num)` | `AsetController::edit/$1` | Menampilkan form edit aset |
| `POST` | `/aset/update/(:num)` | `AsetController::update/$1` | Validasi & simpan perubahan aset |
| `POST` | `/aset/delete/(:num)` | `AsetController::delete/$1` | Menghapus data aset |

---

## Cara Menjalankan Singkat

1. Masuk ke direktori proyek:
   ```bash
   cd testtulisamc
   ```
2. Sesuaikan konfigurasi database pada file `.env`.
3. Jalankan migrasi tabel `aset`:
   ```bash
   php spark migrate
   ```
4. Jalankan server lokal:
   ```bash
   php spark serve
   ```
5. Buka `http://localhost:8080` di browser.
