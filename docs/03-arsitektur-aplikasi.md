# Arsitektur Aplikasi

Dokumen ini menjelaskan arsitektur aplikasi Laravel, pola MVC yang digunakan, dan struktur folder project.

---

## Pola Arsitektur: MVC (Model-View-Controller)

Laravel menggunakan pola arsitektur **MVC** yang memisahkan aplikasi menjadi tiga lapisan:

```
┌─────────────────────────────────────────────────┐
│                    REQUEST                       │
│              (Browser / Client)                  │
└─────────────────┬───────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────┐
│              ROUTES (web.php)                    │
│  Menentukan Controller mana yang menangani       │
└─────────────────┬───────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────┐
│           MIDDLEWARE (auth)                       │
│  Memeriksa apakah user sudah login               │
└─────────────────┬───────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────┐
│            CONTROLLER                            │
│  Menerima request, memproses logika bisnis,      │
│  berinteraksi dengan Model, return View          │
└────────┬────────────────────────┬───────────────┘
         │                        │
         ▼                        ▼
┌────────────────┐     ┌────────────────────┐
│     MODEL      │     │       VIEW         │
│  Berinteraksi  │     │  Template Blade    │
│  dengan DB     │     │  Render HTML       │
└────────────────┘     └────────────────────┘
```

---

## Struktur Folder Project

```
pakar_kesehatan_laravel/
│
├── app/                          # Kode aplikasi utama
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php          # Halaman utama (publik)
│   │       ├── LoginController.php         # Autentikasi login/logout
│   │       ├── KonsultasiController.php    # Konsultasi + Forward Chaining
│   │       └── Admin/
│   │           ├── AdminController.php     # Dashboard admin
│   │           ├── GejalaController.php    # CRUD gejala
│   │           ├── PenyakitController.php  # CRUD penyakit
│   │           ├── BasisAturanController.php # CRUD basis aturan
│   │           ├── KonsultasiAdminController.php # Data konsultasi
│   │           └── UserController.php      # CRUD user
│   │
│   └── Models/
│       ├── User.php              # Model user/admin
│       ├── Gejala.php            # Model gejala
│       ├── Penyakit.php          # Model penyakit
│       ├── BasisAturan.php       # Model basis aturan
│       ├── DetailBasisAturan.php # Model detail basis aturan
│       ├── Konsultasi.php        # Model konsultasi
│       ├── DetailKonsultasi.php  # Model detail konsultasi
│       └── DetailPenyakit.php    # Model detail penyakit (hasil)
│
├── database/
│   ├── migrations/               # File migrasi (pembuatan tabel)
│   └── seeders/                  # File seeder (data awal)
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── GejalaSeeder.php
│       ├── PenyakitSeeder.php
│       └── BasisAturanSeeder.php
│
├── resources/views/              # Template Blade (tampilan)
│   ├── layouts/
│   │   ├── app.blade.php         # Layout halaman publik
│   │   └── admin.blade.php       # Layout halaman admin
│   ├── home.blade.php            # Landing page
│   ├── auth/
│   │   └── login.blade.php       # Halaman login
│   ├── konsultasi/
│   │   ├── index.blade.php       # Form konsultasi
│   │   └── hasil.blade.php       # Hasil diagnosis
│   └── admin/
│       ├── dashboard.blade.php   # Dashboard admin
│       ├── gejala/               # CRUD views gejala
│       ├── penyakit/             # CRUD views penyakit
│       ├── aturan/               # CRUD views basis aturan
│       ├── konsultasi/           # Views data konsultasi
│       └── user/                 # CRUD views user
│
├── routes/
│   └── web.php                   # Definisi semua route
│
├── public/
│   └── gambar/                   # File gambar/aset
│
├── docs/                         # Dokumentasi project
│
├── .env                          # Konfigurasi environment
├── composer.json                 # Dependencies PHP
└── artisan                       # CLI Laravel
```

---

## Penjelasan Tiap Layer

### 1. Models (app/Models/)

Model mewakili tabel database dan mendefinisikan:
- **Fillable attributes**: Kolom yang bisa diisi massal
- **Relationships**: Relasi antar tabel (hasMany, belongsTo)
- **Casts**: Konversi tipe data otomatis

```php
// Contoh: Model BasisAturan
class BasisAturan extends Model
{
    protected $fillable = ['penyakit_id'];

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailBasisAturan::class);
    }
}
```

### 2. Controllers (app/Http/Controllers/)

Controller menangani logika bisnis:
- **Menerima request** dari route
- **Memproses data** menggunakan Model
- **Mengembalikan response** (View atau JSON)

Controller dibagi menjadi dua kategori:
- **Public Controllers**: `HomeController`, `KonsultasiController`, `LoginController`
- **Admin Controllers**: Semua controller di folder `Admin/`

### 3. Views (resources/views/)

View menggunakan **Blade Template Engine** Laravel:
- **Layout inheritance**: `@extends('layouts.app')`
- **Section**: `@section('content')` dan `@yield('content')`
- **Directives**: `@if`, `@foreach`, `@csrf`, dll.

### 4. Routes (routes/web.php)

Route menghubungkan URL dengan Controller:
- **Public routes**: Bisa diakses tanpa login
- **Auth routes**: Login/logout
- **Admin routes**: Dilindungi middleware `auth`

### 5. Middleware

Middleware adalah filter request sebelum sampai ke Controller:
- **`auth`**: Memastikan user sudah login sebelum mengakses halaman admin
- Jika belum login, user diredirect ke halaman login
