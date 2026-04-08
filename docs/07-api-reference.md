# API & Route Reference

Dokumen ini berisi daftar lengkap endpoint/route yang tersedia.

---

## Public Routes (Tanpa Login)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/` | `HomeController@index` | Landing page |
| GET | `/konsultasi` | `KonsultasiController@index` | Form konsultasi |
| POST | `/konsultasi/proses` | `KonsultasiController@proses` | Proses Forward Chaining |
| GET | `/konsultasi/hasil/{id}` | `KonsultasiController@hasil` | Hasil diagnosis |
| GET | `/api/questions` | `KonsultasiController@getQuestions` | API JSON gejala (AJAX) |

---

## Auth Routes

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/login` | `LoginController@showForm` | Form login |
| POST | `/login` | `LoginController@login` | Proses login |
| GET | `/logout` | `LoginController@logout` | Proses logout |

---

## Admin Routes (Perlu Login)

Semua route berawalan `/admin` dan dilindungi middleware `auth`.

### Dashboard
| Method | URL | Name | Keterangan |
|--------|-----|------|------------|
| GET | `/admin` | `admin.dashboard` | Dashboard statistik |

### CRUD Gejala
| Method | URL | Name | Keterangan |
|--------|-----|------|------------|
| GET | `/admin/gejala` | `admin.gejala.index` | Daftar gejala |
| GET | `/admin/gejala/create` | `admin.gejala.create` | Form tambah |
| POST | `/admin/gejala` | `admin.gejala.store` | Simpan baru |
| GET | `/admin/gejala/{id}/edit` | `admin.gejala.edit` | Form edit |
| PUT | `/admin/gejala/{id}` | `admin.gejala.update` | Update |
| DELETE | `/admin/gejala/{id}` | `admin.gejala.destroy` | Hapus |

### CRUD Penyakit (Jenis Jerawat)
| Method | URL | Name | Keterangan |
|--------|-----|------|------------|
| GET | `/admin/penyakit` | `admin.penyakit.index` | Daftar penyakit |
| GET | `/admin/penyakit/create` | `admin.penyakit.create` | Form tambah |
| POST | `/admin/penyakit` | `admin.penyakit.store` | Simpan baru |
| GET | `/admin/penyakit/{id}/edit` | `admin.penyakit.edit` | Form edit |
| PUT | `/admin/penyakit/{id}` | `admin.penyakit.update` | Update |
| DELETE | `/admin/penyakit/{id}` | `admin.penyakit.destroy` | Hapus |

### CRUD Basis Aturan
| Method | URL | Name | Keterangan |
|--------|-----|------|------------|
| GET | `/admin/aturan` | `admin.aturan.index` | Daftar aturan |
| GET | `/admin/aturan/create` | `admin.aturan.create` | Form tambah |
| POST | `/admin/aturan` | `admin.aturan.store` | Simpan baru |
| GET | `/admin/aturan/{id}` | `admin.aturan.show` | Detail aturan |
| GET | `/admin/aturan/{id}/edit` | `admin.aturan.edit` | Form edit |
| PUT | `/admin/aturan/{id}` | `admin.aturan.update` | Update |
| DELETE | `/admin/aturan/{id}` | `admin.aturan.destroy` | Hapus |

### Data Konsultasi
| Method | URL | Name | Keterangan |
|--------|-----|------|------------|
| GET | `/admin/konsultasi` | `admin.konsultasi.index` | Daftar konsultasi |
| GET | `/admin/konsultasi/{id}` | `admin.konsultasi.show` | Detail konsultasi |
| DELETE | `/admin/konsultasi/{id}` | `admin.konsultasi.destroy` | Hapus |

### Manajemen User
| Method | URL | Name | Keterangan |
|--------|-----|------|------------|
| GET | `/admin/user` | `admin.user.index` | Daftar user |
| GET | `/admin/user/create` | `admin.user.create` | Form tambah |
| POST | `/admin/user` | `admin.user.store` | Simpan baru |
| DELETE | `/admin/user/{id}` | `admin.user.destroy` | Hapus |

---

## API Endpoint: GET /api/questions

Endpoint ini digunakan oleh halaman konsultasi untuk memuat pertanyaan secara AJAX.

### Response Format (JSON):
```json
[
    {
        "idgejala": 1,
        "nmgejala": "Daun menguning",
        "idpenyakit": 9,
        "idaturan": 2
    },
    {
        "idgejala": 2,
        "nmgejala": "Daun mengering",
        "idpenyakit": 11,
        "idaturan": 11
    }
]
```

### Keterangan Field:
| Field | Tipe | Keterangan |
|-------|------|------------|
| `idgejala` | integer | ID gejala |
| `nmgejala` | string | Nama/deskripsi gejala |
| `idpenyakit` | integer | ID penyakit terkait |
| `idaturan` | integer | ID basis aturan |

---

## Lihat Semua Route via Artisan

```bash
php artisan route:list
```
