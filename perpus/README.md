# Perpustakaan Digital (PHP + MySQL)

Aplikasi web perpustakaan digital sesuai wireframe (login, beranda, katalog, detail buku,
riwayat peminjaman, profil anggota, dashboard admin, kelola buku, kelola anggota) lengkap
dengan popup konfirmasi (pinjam buku, pengembalian, pembayaran denda, tambah/edit data).

## Cara Instalasi (XAMPP / Laragon / sejenisnya)

1. Copy folder `perpus` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buat database dengan mengimpor file `schema.sql` melalui phpMyAdmin
   (atau `mysql -u root -p < schema.sql`).
3. Buka `config.php`, sesuaikan:
   - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` dengan konfigurasi MySQL anda.
   - `BASE_URL` dengan alamat folder project anda, contoh:
     `define('BASE_URL', 'http://localhost/perpus/');`
4. Pastikan folder `uploads/covers` dan `uploads/photos` memiliki izin tulis (writable).
5. Akses aplikasi melalui browser: `http://localhost/perpus/`

## Akun Demo

- **Admin**  : admin@perpus.com / admin123
- **Anggota**: budi@mail.com / anggota123

> Catatan: Sesuai permintaan, password disimpan & diverifikasi sebagai **plain text**
> (tanpa hashing) di tabel `users`, kolom `password`.

## Struktur Halaman (sesuai wireframe)

| Screen | File |
|---|---|
| 1. Login | `login.php` |
| 2. Beranda Anggota | `beranda.php` |
| 3. Katalog Buku | `katalog.php` |
| 4. Detail Buku (+ popup Pinjam Buku) | `detail_buku.php` |
| 5. Riwayat Peminjaman (+ popup Pengembalian, Bayar Denda) | `riwayat.php` |
| 6. Profil Anggota (+ popup Edit Profil, Ganti Password) | `profil.php` |
| 7. Dashboard Admin | `admin/dashboard.php` |
| 7. Kelola Buku Admin (+ popup Form Tambah/Edit Buku) | `admin/kelola_buku.php` |
| 7. Kelola Anggota Admin (+ popup Form Tambah/Edit Anggota) | `admin/kelola_anggota.php` |
| Tambahan | `register.php`, `lupa_password.php`, `logout.php` |

## Fitur Utama

- Login & register dengan password plain text.
- Beranda: pencarian, kategori, buku populer, rekomendasi, banner featured.
- Katalog: pencarian + filter kategori/status/tahun + pagination.
- Detail buku: info lengkap + tombol Pinjam Sekarang + popup konfirmasi pinjam.
- Riwayat: tab Aktif / Selesai / Terlambat, tombol Perpanjang, Kembalikan (popup),
  Bayar Denda (popup), perhitungan denda otomatis berdasarkan keterlambatan.
- Profil: statistik peminjaman, edit profil (+upload foto), ganti password, notifikasi toggle, keluar.
- Admin Dashboard: ringkasan total buku/anggota/dipinjam/terlambat, grafik aktivitas 7 hari, daftar keterlambatan.
- Admin Kelola Buku: CRUD lengkap (tambah/edit/hapus) dengan upload cover, pencarian.
- Admin Kelola Anggota: CRUD lengkap (tambah/edit/hapus), lihat status keterlambatan & denda, konfirmasi bayar denda.

## Konfigurasi Denda

Diatur di `config.php`:
```php
define('DENDA_PER_HARI', 2000); // Rp per hari keterlambatan
define('LAMA_PINJAM', 7);       // masa pinjam (hari)
```
