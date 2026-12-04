# Web Peminjaman Barang

Aplikasi web untuk mengelola inventaris dan transaksi peminjaman barang. Dibangun dengan Laravel 10 dan Bootstrap 5, aplikasi ini membedakan hak akses antara **superadmin** dan **pegawai**.

## Fitur

### Superadmin
- Melihat dashboard inventaris.
- Menambah, mengubah, dan menghapus data barang.
- Melihat dan mengubah data peminjaman.
- Menghapus riwayat peminjaman.

### Pegawai
- Melihat daftar barang yang tersedia.
- Membuat pengajuan peminjaman.
- Mengisi nama peminjam serta tanggal pinjam dan tanggal kembali.
- Melihat halaman peminjaman miliknya.

### Autentikasi
- Registrasi akun pegawai.
- Login dan logout.
- Pengarahan halaman berdasarkan peran pengguna.
- Validasi input dan proteksi route menggunakan middleware.

## Teknologi

- PHP 8.1+
- Laravel 10
- MySQL / MariaDB
- Blade Template
- Bootstrap 5
- Vite 5
- Composer
- npm

## Struktur Database

| Tabel | Deskripsi |
|---|---|
| `users` | Akun pengguna beserta role |
| `roles` | Peran `superadmin` dan `pegawai` |
| `kategoris` | Kategori barang |
| `data_barangs` | Data barang, stok, kategori, dan gambar |
| `pinjams` | Transaksi peminjaman barang |

## Struktur Direktori

```text
app/
  Http/Controllers/    Controller autentikasi, barang, dan peminjaman
  Http/Middleware/     Middleware autentikasi dan pemeriksaan role
  Models/              Model pengguna, role, barang, kategori, dan peminjaman
database/
  migrations/          Struktur tabel database
  seeders/             Data awal kategori dan pengguna contoh
resources/views/       Tampilan Blade aplikasi
routes/web.php         Route web utama
public/                Aset publik
storage/app/public/    Penyimpanan gambar barang
```

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP 8.1 atau lebih baru
- Composer
- Node.js 18 atau lebih baru
- npm
- MySQL atau MariaDB
- Ekstensi PHP yang dibutuhkan Laravel

## Instalasi dan Konfigurasi

### 1. Masuk ke direktori proyek

```bash
cd "Web-Peminjaman-Barang"
```

### 2. Instal dependency

```bash
composer install
npm install
```

### 3. Buat file environment

**Windows (Command Prompt):**

```cmd
copy .env.example .env
```

**Linux / macOS:**

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Konfigurasi database

Buat database baru di MySQL atau MariaDB, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Jalankan migrasi

```bash
php artisan migrate
```

### 7. Buat role pengguna

Role harus tersedia sebelum akun atau seeder pengguna dibuat.

```bash
php artisan tinker
```

Kemudian jalankan:

```php
App\Models\Role::create(['role_name' => 'superadmin']);
App\Models\Role::create(['role_name' => 'pegawai']);
exit
```

`role_id = 1` digunakan untuk superadmin dan `role_id = 2` digunakan untuk pegawai.

### 8. Isi kategori awal

```bash
php artisan db:seed
```

Seeder akan menambahkan kategori Hardware, Wireless, Jaringan, dan Kabel.

### 9. Buat storage link

```bash
php artisan storage:link
```

## Menjalankan Aplikasi

Buka dua terminal pada direktori proyek.

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Akses aplikasi melalui:

- Laravel: `http://127.0.0.1:8000`
- Vite: `http://localhost:5173`

Untuk menghasilkan aset production:

```bash
npm run build
```

## Membuat Akun

Halaman `/register` dapat digunakan untuk membuat akun pegawai. Form registrasi saat ini mengirimkan `role_id = 2` secara tetap.

Untuk membuat akun superadmin, gunakan Artisan Tinker setelah role tersedia:

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'password' => Illuminate\Support\Facades\Hash::make('password'),
    'role_id' => 1
]);
exit
```

## Route Utama

| Route | Akses | Fungsi |
|---|---|---|
| `/login` | Publik | Login pengguna |
| `/register` | Publik | Registrasi pegawai |
| `/dashboard` | Superadmin | Dashboard inventaris |
| `/tambah` | Superadmin | Form tambah barang |
| `/post` | Superadmin | Daftar dan pengelolaan barang |
| `/datapinjam` | Terautentikasi | Daftar dan pengelolaan peminjaman |
| `/user` atau `/userdash` | Pegawai | Katalog dan peminjaman barang |

## Pengujian

```bash
php artisan test
```

Untuk format dan pemeriksaan kode menggunakan Laravel Pint:

```bash
./vendor/bin/pint
```

Pada Windows, Laravel Pint juga dapat dijalankan dengan:

```cmd
vendor\bin\pint
```

## Catatan Pengembangan

- Gambar barang disimpan melalui Laravel storage. Jalankan `php artisan storage:link` agar dapat diakses publik.
- Tidak ada file `.env` bawaan yang disertakan; gunakan `.env.example`.
- Pastikan role dengan ID 1 dan 2 tersedia sebelum membuat akun pengguna.
- Hapus atau ganti kredensial contoh sebelum menerapkan aplikasi ke lingkungan produksi.

## Lisensi

Framework Laravel menggunakan lisensi MIT. Lisensi khusus untuk aplikasi ini dapat ditambahkan oleh pemilik proyek.
