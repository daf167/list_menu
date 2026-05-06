# Web CRUD Daftar Harga Makanan

Aplikasi web CRUD daftar harga makanan berbasis **CodeIgniter 4** dan **MySQL**.
Project ini dibuat untuk mengelola data menu makanan, minuman, dan camilan, lengkap dengan **upload foto**, **deskripsi makanan**, **halaman user**, serta **dashboard admin yang dilindungi login**.

## Fitur Utama

- CRUD data makanan: tambah, lihat, ubah, hapus
- Upload foto makanan ke folder `public/uploads/makanan`
- Simpan nama file foto ke database
- Hapus foto lama saat data di-update atau dihapus
- Input `deskripsi` makanan
- Halaman publik untuk user melihat daftar menu
- Dashboard admin terpisah dan wajib login
- Tampilan modern dan responsif dengan Bootstrap 5
- Tabel admin menggunakan DataTables
- Notifikasi interaktif menggunakan SweetAlert2
- Format harga Rupiah
- Badge kategori: `Makanan`, `Minuman`, `Camilan`

## Teknologi

- PHP 8.2
- CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 5 CDN
- DataTables
- SweetAlert2
- XAMPP

## Struktur Fitur

### Halaman User

Halaman user bersifat publik dan digunakan untuk melihat daftar menu dalam bentuk card.

- URL: `/`
- Alternatif URL: `/menu`
- Menampilkan foto, nama makanan, kategori, harga, dan deskripsi
- Ada filter kategori untuk mempermudah pencarian menu

### Halaman Admin

Halaman admin digunakan untuk mengelola data menu dan hanya bisa diakses setelah login.

- URL login: `/login`
- URL dashboard admin: `/admin/makanan`
- Fitur admin:
  - tambah menu
  - edit menu
  - hapus menu
  - upload atau ganti foto
  - isi deskripsi makanan
  - pencarian cepat dengan DataTables

## Login Admin

Credential default admin disimpan di file `.env`:

```env
admin.username = admin
admin.password = admin123
```

Silakan ubah credential tersebut sebelum dipakai di lingkungan produksi atau presentasi final.

## Struktur Database

Nama database:

```text
db_harga_makanan
```

Tabel utama:

```text
makanan
```

Kolom tabel `makanan`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | int, auto increment | Primary key |
| nama_makanan | varchar | Nama menu |
| deskripsi | text | Deskripsi makanan |
| kategori | enum | `Makanan`, `Minuman`, `Camilan` |
| harga | int | Harga menu |
| foto | varchar | Nama file foto |

## Migration

Migration yang digunakan:

- [app/Database/Migrations/2026-05-05-153600_CreateMakananTable.php](app/Database/Migrations/2026-05-05-153600_CreateMakananTable.php)
- [app/Database/Migrations/2026-05-05-155300_AddDeskripsiToMakananTable.php](app/Database/Migrations/2026-05-05-155300_AddDeskripsiToMakananTable.php)

Jalankan migration dengan perintah:

```bash
php spark migrate
```

## Konfigurasi Project

File konfigurasi utama:

- [.env](.env)
- [app/Config/Routes.php](app/Config/Routes.php)
- [app/Config/Filters.php](app/Config/Filters.php)

Contoh isi `.env` yang dipakai project ini:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/sismul/public/'
app.indexPage = ''

database.default.hostname = localhost
database.default.database = db_harga_makanan
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

admin.username = admin
admin.password = admin123
```

## Cara Menjalankan

### 1. Clone atau buka project

Letakkan project di folder:

```text
C:\xampp\htdocs\sismul
```

### 2. Install dependency

```bash
composer install
```

### 3. Pastikan extension PHP aktif

Minimal extension berikut harus aktif:

- `intl`
- `mbstring`
- `mysqli`

### 4. Buat database

Buat database baru dengan nama:

```sql
CREATE DATABASE db_harga_makanan;
```

### 5. Jalankan migration

```bash
php spark migrate
```

### 6. Jalankan project

Pakai salah satu cara berikut:

#### Opsi A: lewat Apache XAMPP

Buka:

```text
http://localhost/sismul/public/
```

#### Opsi B: lewat built-in server CodeIgniter

```bash
php spark serve
```

Lalu buka:

```text
http://localhost:8080/
```

## Daftar Route

| Route | Method | Fungsi |
|---|---|---|
| `/` | GET | Halaman menu user |
| `/menu` | GET | Halaman menu user |
| `/login` | GET, POST | Login admin |
| `/logout` | GET | Logout admin |
| `/admin/makanan` | GET | Dashboard admin |
| `/admin/makanan/create` | GET | Form tambah menu |
| `/admin/makanan` | POST | Simpan data menu |
| `/admin/makanan/{id}/edit` | GET | Form edit menu |
| `/admin/makanan/{id}` | POST | Update data menu |
| `/admin/makanan/{id}/delete` | POST | Hapus data menu |

## Struktur Folder Penting

```text
app/
|-- Config/
|   |-- Filters.php
|   `-- Routes.php
|-- Controllers/
|   |-- Auth.php
|   `-- Makanan.php
|-- Database/
|   `-- Migrations/
|-- Filters/
|   `-- AdminAuthFilter.php
|-- Models/
|   `-- MakananModel.php
`-- Views/
    |-- auth/
    |   `-- login.php
    |-- layouts/
    |   `-- main.php
    `-- makanan/
        |-- form.php
        |-- index.php
        `-- menu_user.php

public/
`-- uploads/
    `-- makanan/
```

## File Penting

- [app/Controllers/Auth.php](app/Controllers/Auth.php)
- [app/Controllers/Makanan.php](app/Controllers/Makanan.php)
- [app/Models/MakananModel.php](app/Models/MakananModel.php)
- [app/Views/makanan/menu_user.php](app/Views/makanan/menu_user.php)
- [app/Views/makanan/index.php](app/Views/makanan/index.php)
- [app/Views/makanan/form.php](app/Views/makanan/form.php)
- [app/Views/auth/login.php](app/Views/auth/login.php)

## Upload Foto

Aturan upload foto:

- format file: `jpg`, `jpeg`, `png`
- maksimal ukuran: `2MB`
- file disimpan ke folder:

```text
public/uploads/makanan
```

## Catatan Penggunaan

- Jika membuka project lewat Apache XAMPP, pastikan `Apache` dan `MySQL` aktif
- Jika baru mengaktifkan extension `intl`, restart Apache terlebih dahulu
- Jika halaman admin tidak bisa dibuka, pastikan login dulu melalui `/login`
- Jika data belum muncul di halaman user, cek isi tabel `makanan` di phpMyAdmin

## Cara Melihat Database

Paling mudah lewat phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Lalu pilih database:

```text
db_harga_makanan
```

Atau lewat terminal:

```bash
C:\xampp\mysql\bin\mysql.exe -u root -D db_harga_makanan
```

Lalu jalankan:

```sql
SHOW TABLES;
DESCRIBE makanan;
SELECT * FROM makanan;
```

## Pengembang

Project ini dibuat sebagai aplikasi manajemen daftar harga makanan berbasis web dengan CodeIgniter 4.

