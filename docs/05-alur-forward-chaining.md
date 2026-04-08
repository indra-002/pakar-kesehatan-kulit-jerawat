# Algoritma Forward Chaining

Dokumen ini menjelaskan secara detail metode Forward Chaining yang digunakan dalam sistem pakar untuk mendiagnosis jenis jerawat berdasarkan gejala yang dialami pengguna.

---

## Apa itu Forward Chaining?

**Forward Chaining** (Pelacakan Maju) adalah metode inferensi dalam sistem pakar yang bekerja dengan cara:

1. **Mengumpulkan fakta** (gejala yang dipilih user)
2. **Mencocokkan fakta** dengan aturan-aturan (knowledge base)
3. **Menghasilkan kesimpulan** (diagnosis penyakit dengan persentase)

Proses ini disebut juga **data-driven reasoning** karena dimulai dari data/fakta menuju ke kesimpulan.

---

## Diagram Alur Forward Chaining

```
┌──────────────────┐
│ User menjawab    │
│ pertanyaan gejala│
│ (Ya / Tidak)     │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│ Kumpulkan semua  │
│ gejala yang      │
│ dijawab "Ya"     │
│ (Fakta awal)     │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│ Cocokkan fakta   │
│ dengan basis     │
│ aturan (rules)   │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐     ┌──────────────────┐
│ Untuk setiap     │     │ Basis Aturan:    │
│ penyakit yang    │◄────│ IF G01 AND G03   │
│ memiliki gejala  │     │ THEN Penyakit X  │
│ yang cocok       │     │ (kode: H01)      │
└────────┬─────────┘     └──────────────────┘
         │
         ▼
┌──────────────────┐
│ Hitung persentase│
│ kecocokan:       │
│                  │
│ matched_gejala   │
│ ─────────────── │
│ total_gejala     │
│ × 100%           │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│ Simpan hasil     │
│ diagnosis dengan │
│ persentase       │
│ ke database      │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│ Tampilkan hasil  │
│ diurutkan dari   │
│ persentase       │
│ tertinggi        │
└──────────────────┘
```

---

## Implementasi dalam Kode

Implementasi Forward Chaining terdapat di file `app/Http/Controllers/KonsultasiController.php` method `proses()`.

### Langkah 1: Kumpulkan Fakta (Gejala yang Dipilih)

```php
// Collect selected symptoms (yang dijawab "Ya")
$selectedGejala = [];
foreach ($request->all() as $key => $value) {
    if (str_starts_with($key, 'jawaban')) {
        $index = substr($key, 7);
        $idgejala = $request->input('idgejala' . $index);
        if ($value === 'ya') {
            $selectedGejala[] = $idgejala;
        }
    }
}
```

### Langkah 2: Tentukan Penyakit yang Terkait

```php
// Determine diseases based on selected symptoms 
$selectedPenyakit = [];
foreach ($selectedGejala as $gejalaId) {
    $aturans = DetailBasisAturan::where('gejala_id', $gejalaId)
        ->with('basisAturan')
        ->get();

    foreach ($aturans as $aturan) {
        $penyakitId = $aturan->basisAturan->penyakit_id;
        if (!in_array($penyakitId, $selectedPenyakit)) {
            $selectedPenyakit[] = $penyakitId;
        }
    }
}
```

**Penjelasan**: 
- Untuk setiap gejala yang dipilih user, sistem mencari aturan-aturan yang mengandung gejala tersebut
- Dari aturan tersebut, sistem mendapatkan penyakit-penyakit yang terkait

### Langkah 3: Hitung Persentase Kecocokan

```php
foreach ($selectedPenyakit as $penyakitId) {
    // Hitung total gejala untuk penyakit ini
    $totalGejala = DetailBasisAturan::whereHas('basisAturan', function ($q) use ($penyakitId) {
        $q->where('penyakit_id', $penyakitId);
    })->count();

    // Hitung berapa gejala yang cocok
    $matched = 0;
    foreach ($selectedGejala as $gejalaId) {
        $exists = DetailBasisAturan::where('gejala_id', $gejalaId)
            ->whereHas('basisAturan', function ($q) use ($penyakitId) {
                $q->where('penyakit_id', $penyakitId);
            })->exists();

        if ($exists) {
            $matched++;
        }
    }

    // Hitung persentase
    $accuracy = $totalGejala > 0 
        ? round(($matched / $totalGejala) * 100, 2) 
        : 0;
}
```

### Rumus Perhitungan:

```
                   Jumlah gejala yang cocok
Persentase (%) = ─────────────────────────── × 100
                   Total gejala pada aturan
```

### Contoh Perhitungan:

**Aturan untuk Penyakit H01 (Ulat Tritip)**: Gejala = G03, G08, G10, G28, G29, G30, G31, G32 (8 gejala)

**User memilih gejala**: G03, G08, G10, G15, G28

**Gejala yang cocok**: G03 ✓, G08 ✓, G10 ✓, G28 ✓ = 4 gejala cocok

**Persentase**: (4 / 8) × 100 = **50%**

---

## Skip Logic (Optimasi Pertanyaan)

Untuk mengurangi jumlah pertanyaan, sistem menggunakan **skip logic** di sisi client (JavaScript):

```javascript
function nextQuestion(answer, index, idgejala, idpenyakit) {
    if (answer === 'tidak') {
        // Skip semua penyakit yang terkait gejala ini
        symptomDiseaseMap[idgejala].forEach(disease => {
            skippedDiseases[disease] = true;
        });
    }
    askedSymptoms[idgejala] = true;
}
```

**Cara kerja:**
- Jika user menjawab "Tidak" pada suatu gejala
- Sistem menandai semua penyakit yang membutuhkan gejala tersebut sebagai "skipped"
- Pertanyaan untuk gejala lain yang hanya terkait penyakit yang sudah di-skip akan dilewati
- Ini mempercepat proses konsultasi secara signifikan

---

## Struktur Basis Aturan (Knowledge Base)

Basis aturan dalam database disimpan dalam format:

```
ATURAN 1: IF G08 AND G10 AND G32 AND G36 AND G40 AND G41 THEN H05 (Belalang)
ATURAN 2: IF G01 AND G08 AND G10 AND G28 AND G46 THEN H09 (Kumbang Daun)
ATURAN 3: IF G01 AND G04 AND G15 AND G45 THEN H08 (Kutu Daun)
...dan seterusnya
```

Setiap aturan terdiri dari:
- **Antecedent (IF)**: Kumpulan gejala yang harus terpenuhi
- **Consequent (THEN)**: Penyakit yang akan didiagnosis

---

## Perbedaan Forward vs Backward Chaining

| Aspek | Forward Chaining | Backward Chaining |
|-------|-----------------|-------------------|
| **Arah** | Fakta → Kesimpulan | Kesimpulan → Fakta |
| **Dimulai dari** | Gejala yang diketahui | Hipotesis penyakit |
| **Cocok untuk** | Banyak indikasi awal | Satu hipotesis spesifik |
| **Sistem ini** | ✅ Digunakan | ❌ Tidak digunakan |
