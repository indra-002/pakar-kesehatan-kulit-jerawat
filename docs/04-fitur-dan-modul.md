# Fitur & Modul Aplikasi

Dokumen ini menjelaskan secara detail semua fitur dan modul yang tersedia dalam Sistem Pakar Kesehatan.

---

## Ringkasan Fitur

| No | Modul | Akses | Keterangan |
|----|-------|-------|------------|
| 1 | Landing Page | Publik | Halaman utama dengan informasi sistem |
| 2 | Konsultasi | Publik | Diagnosa jerawat via pertanyaan interaktif |
| 3 | Hasil Konsultasi | Publik | Menampilkan hasil diagnosis + solusi |
| 4 | Login | Publik | Autentikasi admin |
| 5 | Dashboard Admin | Admin | Statistik ringkasan data |
| 6 | CRUD Gejala | Admin | Kelola data gejala |
| 7 | CRUD Jenis Jerawat | Admin | Kelola data penyakit/jerawat |
| 8 | CRUD Basis Aturan | Admin | Kelola relasi aturan gejala-penyakit |
| 9 | Data Konsultasi | Admin | Lihat & hapus riwayat konsultasi |
| 10 | Manajemen User | Admin | Kelola akun administrator |

---

## 1. Landing Page (Halaman Utama)

**URL**: `/`  
**Akses**: Publik (tanpa login)

### Komponen:
- **Hero Section**: Background gambar dengan judul "Kenali Jenis Jerawatmu!" dan deskripsi singkat sistem
- **Alur Kerja**: 3 kartu langkah (Login, Konsultasi, Hasil & Solusi) dengan gambar
- **Info Section**: Penjelasan metode Forward Chaining dan basis pengetahuan pakar
- **Tombol CTA**: Link langsung ke halaman konsultasi

### Screenshot Referensi:
Menggunakan gambar asli dari project (`indraskincare.png`, `login.png`, `konsultasi.png`, `solusi.png`).

---

## 2. Konsultasi (Diagnosis Interaktif)

**URL**: `/konsultasi`  
**Akses**: Publik (tanpa login)

### Alur Kerja:
1. User memasukkan **nama pengguna**
2. Klik **"Mulai Konsultasi"**
3. Sistem memuat pertanyaan dari database via AJAX (`/api/questions`)
4. User menjawab **"Ya"** atau **"Tidak"** untuk setiap gejala
5. Setelah semua pertanyaan dijawab, klik **"Proses Diagnosis"**
6. Sistem menjalankan algoritma **Forward Chaining**
7. Redirect ke halaman **Hasil Konsultasi**

### Fitur Teknis:
- **Progress bar**: Menunjukkan progres pertanyaan yang sudah dijawab
- **Skip logic**: Jika user menjawab "Tidak" pada suatu gejala, penyakit terkait di-skip
- **AJAX loading**: Pertanyaan dimuat secara asynchronous
- **Hidden inputs**: Jawaban disimpan sebagai hidden form fields

---

## 3. Hasil Konsultasi

**URL**: `/konsultasi/hasil/{id}`  
**Akses**: Publik

### Informasi yang Ditampilkan:
- **Nama pengguna** dan **tanggal konsultasi**
- **Gejala yang dipilih**: Daftar semua gejala yang dijawab "Ya"
- **Hasil diagnosis**: Daftar penyakit teridentifikasi, diurutkan berdasarkan **persentase kecocokan** tertinggi
- Untuk setiap penyakit:
  - Nama penyakit + kode
  - Persentase kecocokan (badge warna berbeda berdasarkan tingkat)
  - Keterangan detail
  - **Solusi penanganan** dalam kotak khusus

### Kode Warna Persentase:
| Warna | Range | Keterangan |
|-------|-------|------------|
| Hijau | ≥ 60% | Kecocokan tinggi |
| Kuning | 30-59% | Kecocokan sedang |
| Merah | < 30% | Kecocokan rendah |

---

## 4. Login Admin

**URL**: `/login`  
**Akses**: Publik

### Fitur:
- Form login dengan **username** dan **password**
- Validasi server-side menggunakan Laravel Auth
- Password di-hash menggunakan **bcrypt**
- Pesan error jika login gagal
- Tombol "Batal" untuk kembali ke halaman utama

---

## 5. Dashboard Admin

**URL**: `/admin`  
**Akses**: Admin (setelah login)

### Komponen:
- **3 Kartu Statistik**:
  - Total Gejala (warna teal)
  - Total Penyakit (warna ungu)
  - Total Konsultasi (warna orange)
- **Kartu Welcome**: Informasi sistem dan daftar menu yang tersedia

---

## 6. CRUD Data Gejala

**URL**: `/admin/gejala`  
**Akses**: Admin

### Operasi:
| Aksi | URL | Method | Keterangan |
|------|-----|--------|------------|
| Lihat semua | `/admin/gejala` | GET | Tabel semua gejala |
| Tambah | `/admin/gejala/create` | GET | Form tambah gejala |
| Simpan | `/admin/gejala` | POST | Proses simpan |
| Edit | `/admin/gejala/{id}/edit` | GET | Form edit gejala |
| Update | `/admin/gejala/{id}` | PUT | Proses update |
| Hapus | `/admin/gejala/{id}` | DELETE | Hapus dengan konfirmasi |

### Validasi:
- Kode: wajib, max 10 karakter, unik
- Nama gejala: wajib, max 200 karakter, unik

---

## 7. CRUD Data Jenis Jerawat (Penyakit)

**URL**: `/admin/penyakit`  
**Akses**: Admin

### Operasi:
| Aksi | URL | Method |
|------|-----|--------|
| Lihat semua | `/admin/penyakit` | GET |
| Tambah | `/admin/penyakit/create` | GET |
| Simpan | `/admin/penyakit` | POST |
| Edit | `/admin/penyakit/{id}/edit` | GET |
| Update | `/admin/penyakit/{id}` | PUT |
| Hapus | `/admin/penyakit/{id}` | DELETE |

### Validasi:
- Kode: wajib, max 10 karakter, unik
- Nama: wajib, max 50 karakter, unik
- Keterangan: wajib, teks
- Solusi: wajib, teks

---

## 8. CRUD Basis Aturan

**URL**: `/admin/aturan`  
**Akses**: Admin

### Operasi:
| Aksi | URL | Method |
|------|-----|--------|
| Lihat semua | `/admin/aturan` | GET |
| Tambah | `/admin/aturan/create` | GET |
| Simpan | `/admin/aturan` | POST |
| Detail | `/admin/aturan/{id}` | GET |
| Edit | `/admin/aturan/{id}/edit` | GET |
| Update | `/admin/aturan/{id}` | PUT |
| Hapus | `/admin/aturan/{id}` | DELETE |

### Fitur Khusus:
- **Dropdown penyakit**: Memilih penyakit yang terkait
- **Checkbox gejala**: Memilih gejala-gejala yang menjadi syarat
- **Validasi duplikasi**: Tidak boleh ada 2 aturan untuk penyakit yang sama
- **Detail view**: Menampilkan semua gejala yang terkait

---

## 9. Data Konsultasi (Admin)

**URL**: `/admin/konsultasi`  
**Akses**: Admin

### Fitur:
- **Tabel**: Menampilkan tanggal, nama pengguna semua konsultasi
- **Detail**: Melihat gejala yang dipilih + hasil diagnosis dengan progress bar persentase
- **Hapus**: Menghapus data konsultasi dengan konfirmasi

---

## 10. Manajemen User/Admin

**URL**: `/admin/user`  
**Akses**: Admin

### Fitur:
- **Tabel user**: Username dan role
- **Tambah user**: Form dengan username, password, konfirmasi password
- **Hapus user**: Menghapus dengan konfirmasi
- Password otomatis di-hash menggunakan bcrypt saat disimpan
