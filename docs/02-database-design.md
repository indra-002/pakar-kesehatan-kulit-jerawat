# Desain Database

Dokumen ini menjelaskan struktur database, relasi antar tabel, dan penjelasan setiap kolom pada sistem pakar.

---

## Nama Database

**`db_pakar_kesehatan`** — menggunakan MySQL/MariaDB dengan charset `utf8mb4`.

---

## Entity Relationship Diagram (ERD)

```
┌─────────────┐       ┌──────────────────┐       ┌───────────────────────┐
│   gejalas   │       │  basis_aturans   │       │ detail_basis_aturans  │
├─────────────┤       ├──────────────────┤       ├───────────────────────┤
│ id (PK)     │◄──────│ id (PK)          │◄──────│ id (PK)              │
│ kode        │       │ penyakit_id (FK) │       │ basis_aturan_id (FK) │
│ nmgejala    │       │ created_at       │       │ gejala_id (FK)       │
│ created_at  │       │ updated_at       │       │ created_at           │
│ updated_at  │       └──────┬───────────┘       │ updated_at           │
└──────┬──────┘              │                   └───────────────────────┘
       │                     │
       │              ┌──────┴───────────┐
       │              │   penyakits      │
       │              ├──────────────────┤
       │              │ id (PK)          │
       │              │ kode             │
       │              │ nmpenyakit       │
       │              │ keterangan       │
       │              │ solusi           │
       │              │ created_at       │
       │              │ updated_at       │
       │              └──────────────────┘
       │
┌──────┴────────────────┐    ┌───────────────────┐    ┌───────────────────────┐
│ detail_konsultasis    │    │   konsultasis     │    │   detail_penyakits    │
├───────────────────────┤    ├───────────────────┤    ├───────────────────────┤
│ id (PK)               │    │ id (PK)           │    │ id (PK)              │
│ konsultasi_id (FK)────┼───►│ tanggal           │◄───┤ konsultasi_id (FK)   │
│ gejala_id (FK)        │    │ nama_pengguna     │    │ penyakit_id (FK)     │
│ created_at            │    │ created_at        │    │ persentase           │
│ updated_at            │    │ updated_at        │    │ created_at           │
└───────────────────────┘    └───────────────────┘    │ updated_at           │
                                                      └───────────────────────┘
```

---

## Struktur Tabel Detail

### 1. Tabel `users` — Data Admin/User

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key, auto increment |
| `username` | varchar(25) | Username login, unique |
| `password` | varchar(255) | Password (di-hash bcrypt) |
| `role` | varchar(10) | Role user, default: 'Admin' |
| `remember_token` | varchar(100) | Token untuk fitur "Remember Me" |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update terakhir |

### 2. Tabel `gejalas` — Data Gejala

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key |
| `kode` | varchar(10) | Kode gejala (misal: G01, G02) |
| `nmgejala` | varchar(200) | Nama/deskripsi gejala |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

**Contoh data:**
| Kode | Nama Gejala |
|------|-------------|
| G01 | Daun menguning |
| G02 | Daun mengering |
| G03 | Terdapat bercak coklat pada daun |

### 3. Tabel `penyakits` — Data Jenis Penyakit/Jerawat

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key |
| `kode` | varchar(10) | Kode penyakit (misal: H01, P01) |
| `nmpenyakit` | varchar(50) | Nama penyakit |
| `keterangan` | text | Deskripsi/keterangan penyakit |
| `solusi` | text | Solusi penanganan |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

### 4. Tabel `basis_aturans` — Data Basis Aturan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key, juga merupakan ID aturan |
| `penyakit_id` | bigint (FK) | Foreign key ke tabel `penyakits` |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

**Relasi**: Satu penyakit bisa memiliki satu basis aturan. Setiap aturan mendefinisikan penyakit mana yang terkait.

### 5. Tabel `detail_basis_aturans` — Detail Gejala per Aturan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key |
| `basis_aturan_id` | bigint (FK) | FK ke `basis_aturans` |
| `gejala_id` | bigint (FK) | FK ke `gejalas` |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

**Relasi**: Satu basis aturan memiliki banyak detail (gejala-gejala yang terkait). Ini adalah tabel pivot yang menghubungkan aturan dengan gejala.

### 6. Tabel `konsultasis` — Data Konsultasi

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key |
| `tanggal` | date | Tanggal konsultasi |
| `nama_pengguna` | varchar(255) | Nama pengguna yang konsultasi |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

### 7. Tabel `detail_konsultasis` — Gejala yang Dipilih

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key |
| `konsultasi_id` | bigint (FK) | FK ke `konsultasis` |
| `gejala_id` | bigint (FK) | FK ke `gejalas` |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

### 8. Tabel `detail_penyakits` — Hasil Diagnosis

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Primary key |
| `konsultasi_id` | bigint (FK) | FK ke `konsultasis` |
| `penyakit_id` | bigint (FK) | FK ke `penyakits` |
| `persentase` | decimal(5,2) | Persentase kecocokan (0-100) |
| `created_at` | timestamp | Waktu pembuatan |
| `updated_at` | timestamp | Waktu update |

---

## Relasi Antar Tabel

| Relasi | Tipe | Keterangan |
|--------|------|------------|
| `penyakits` → `basis_aturans` | One to Many | Satu penyakit bisa punya banyak aturan |
| `basis_aturans` → `detail_basis_aturans` | One to Many | Satu aturan punya banyak detail gejala |
| `gejalas` → `detail_basis_aturans` | One to Many | Satu gejala bisa ada di banyak aturan |
| `konsultasis` → `detail_konsultasis` | One to Many | Satu konsultasi punya banyak gejala dipilih |
| `konsultasis` → `detail_penyakits` | One to Many | Satu konsultasi punya banyak hasil penyakit |
| `gejalas` → `detail_konsultasis` | One to Many | Satu gejala bisa dipilih di banyak konsultasi |
| `penyakits` → `detail_penyakits` | One to Many | Satu penyakit bisa muncul di banyak hasil |

---

## File Migration

Semua file migrasi berada di folder `database/migrations/`:

```
2024_01_01_000001_create_users_table.php
2024_01_01_000002_create_cache_table.php
2024_01_01_000003_create_gejalas_table.php
2024_01_01_000004_create_penyakits_table.php
2024_01_01_000005_create_basis_aturans_table.php
2024_01_01_000006_create_detail_basis_aturans_table.php
2024_01_01_000007_create_konsultasis_table.php
2024_01_01_000008_create_detail_konsultasis_table.php
2024_01_01_000009_create_detail_penyakits_table.php
```

## File Seeder

Semua file seeder berada di folder `database/seeders/`:

| File | Keterangan |
|------|------------|
| `DatabaseSeeder.php` | Master seeder, memanggil semua seeder lainnya |
| `UserSeeder.php` | Membuat user admin default (`admin/admin`) |
| `GejalaSeeder.php` | Mengisi 48 data gejala |
| `PenyakitSeeder.php` | Mengisi 20 data penyakit |
| `BasisAturanSeeder.php` | Mengisi 20 aturan + detail relasi gejala |
