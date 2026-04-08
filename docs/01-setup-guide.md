# Panduan Instalasi & Setup Project

Dokumen ini menjelaskan langkah-langkah instalasi dan konfigurasi project Sistem Pakar Kesehatan dari awal hingga siap dijalankan.

---

## Prasyarat (Requirements)

Pastikan software berikut sudah terinstall di komputer Anda:

| Software | Versi Minimum | Keterangan |
|----------|---------------|------------|
| **PHP** | 8.2 | Dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` |
| **Composer** | 2.x | Dependency manager untuk PHP |
| **MySQL / MariaDB** | 5.7 / 10.4 | Database server |
| **XAMPP** | 8.2+ | Opsional, sudah termasuk PHP + MySQL + Apache |
| **Node.js** | 18+ | Untuk build asset (opsional) |
| **Git** | 2.x | Version control (opsional) |

---

## Langkah 1: Clone / Download Project

```bash
# Jika menggunakan Git
git clone <repository-url> pakar_kesehatan_laravel

# Atau extract file ZIP ke folder:
# c:\xampp\htdocs\laravel\pakar_kesehatan_laravel
```

---

## Langkah 2: Install Dependencies

Buka terminal/command prompt, masuk ke folder project:

```bash
cd c:\xampp\htdocs\laravel\pakar_kesehatan_laravel

# Install dependencies PHP
composer install
```

Perintah ini akan mengunduh dan menginstall semua package yang dibutuhkan Laravel sesuai file `composer.json`.

---

## Langkah 3: Konfigurasi Environment (.env)

1. **Copy file `.env.example` menjadi `.env`** (jika belum ada):
   ```bash
   copy .env.example .env
   ```

2. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

3. **Edit file `.env`** dan sesuaikan konfigurasi database:

   ```env
   APP_NAME="Sistem Pakar Kesehatan"
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_pakar_kesehatan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   > **Catatan**: Jika menggunakan XAMPP, biasanya `DB_USERNAME=root` dan `DB_PASSWORD=` (kosong).

---

## Langkah 4: Buat Database

Buat database baru di MySQL:

### Melalui phpMyAdmin:
1. Buka `http://localhost/phpmyadmin`
2. Klik **"New"** di sidebar kiri
3. Masukkan nama database: `db_pakar_kesehatan`
4. Pilih collation: `utf8mb4_unicode_ci`
5. Klik **"Create"**

### Melalui Command Line:
```bash
mysql -u root -e "CREATE DATABASE db_pakar_kesehatan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

---

## Langkah 5: Jalankan Migrasi Database

Migrasi akan membuat semua tabel yang dibutuhkan secara otomatis:

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
INFO  Running migrations.

  create_users_table ............... DONE
  create_cache_table ............... DONE
  create_gejalas_table ............. DONE
  create_penyakits_table ........... DONE
  create_basis_aturans_table ....... DONE
  create_detail_basis_aturans_table  DONE
  create_konsultasis_table ......... DONE
  create_detail_konsultasis_table .. DONE
  create_detail_penyakits_table .... DONE
```

---

## Langkah 6: Jalankan Seeder (Data Awal)

Seeder akan mengisi database dengan data awal (gejala, penyakit, basis aturan, user admin):

```bash
php artisan db:seed
```

**Atau jalankan migrasi + seeder sekaligus:**
```bash
php artisan migrate --seed
```

**Atau reset dan seed ulang:**
```bash
php artisan migrate:fresh --seed
```

---

## Langkah 7: Jalankan Server Development

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## Langkah 8: Akses Aplikasi

| URL | Keterangan |
|-----|------------|
| `http://localhost:8000` | Halaman utama (publik) |
| `http://localhost:8000/konsultasi` | Halaman konsultasi |
| `http://localhost:8000/login` | Halaman login admin |
| `http://localhost:8000/admin` | Dashboard admin (setelah login) |

### Akun Admin Default:
- **Username**: `admin`
- **Password**: `admin`

---

## Troubleshooting

### Error: "SQLSTATE[HY000] [1049] Unknown database"
**Solusi**: Database belum dibuat. Jalankan langkah 4 terlebih dahulu.

### Error: "No application encryption key has been specified"
**Solusi**: Jalankan `php artisan key:generate`

### Error: "Class not found"
**Solusi**: Jalankan `composer dump-autoload`

### Port 8000 sudah digunakan
**Solusi**: Gunakan port lain: `php artisan serve --port=8080`

### File gambar tidak muncul
**Solusi**: Pastikan folder `public/gambar/` berisi file gambar dari project asli. Copy dari folder `pakar_kesehatan/gambar/` ke `pakar_kesehatan_laravel/public/gambar/`.

---

## Struktur Command Artisan yang Sering Digunakan

```bash
# Jalankan server
php artisan serve

# Migrasi database
php artisan migrate

# Reset & seed ulang database
php artisan migrate:fresh --seed

# Bersihkan cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Lihat daftar route
php artisan route:list
```
