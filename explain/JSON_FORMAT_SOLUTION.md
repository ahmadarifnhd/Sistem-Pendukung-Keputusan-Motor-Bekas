# Panduan Format JSON untuk Kolom C7-C20

## RINGKASAN PERBAIKAN & SOLUSI

✅ **Masalah yang ditemukan dan diperbaiki:**
1. C7 Format di database: Double-encoded (`"\"Murah\""`) → Fixed: Single-encoded (`"Murah"`)
2. C7 Atribut: `Cost` (salah) → Fixed: `Text` (benar)
3. C7 Score Honda Vario 160: Score 1 (salah) → Fixed: Score 3 (benar)
4. SAWCalculationService: Tidak handle JSON dengan benar → Fixed: Proper JSON decoding
5. Form Input: Text input untuk semua → Fixed: Dropdown untuk Text, Number untuk Numeric

---

## FORMAT DATA YANG BENAR

### 1. Text Attribute (untuk kategori seperti Biaya Perawatan, Bahan Bakar)

**Contoh data di database:**
```json
"Murah"
"Normal"
"Mahal"
"Bensin"
"Solar"
"Sangat Baik"
```

**Struktur database:**
```
Kolom: c7 (JSON type)
Value: "Murah"  ← Stored as JSON string
Type: JSON
```

**Cara input di form:**
```html
<select name="c7">
    <option value="">-- Pilih Biaya Perawatan --</option>
    <option value="Murah">Murah (Skor: 3)</option>
    <option value="Normal">Normal (Skor: 2)</option>
    <option value="Mahal">Mahal (Skor: 1)</option>
</select>
```

### 2. Numeric Attribute (untuk nilai dengan range seperti Harga, KM, Tahun, CC, Penumpang)

**Contoh data di database:**
```json
150
97608
2017
1500
7
75000
```

**Struktur database:**
```
Kolom: c1, c2, c3, c4, c5 (JSON type, tapi menyimpan number)
Value: 150  ← Stored as JSON number
Type: JSON
```

**Cara input di form:**
```html
<input type="number" name="c1" placeholder="Masukan Harga..." step="0.01" value="150">
```

---

## Model Casting (Motor.php)

```php
protected $casts = [
    'c7' => 'json',   // Text attribute
    'c8' => 'json',   // Custom criteria
    'c9' => 'json',   // Custom criteria
    // ... hingga c20
];
```

**Dengan casting ini, value otomatis:**
- Decoded saat di-retrieve: `$motor->c7` → `"Murah"` (string, bukan JSON)
- Encoded saat di-save: `$motor->c7 = "Murah"` → disimpan sebagai `"Murah"` (JSON)

---

## SAWCalculationService - Proper JSON Handling

```php
// Step 1: Model casting sudah handle decode otomatis
$value = $motor->c7;  // Sudah decode otomatis, bukan JSON string

// Step 2: Handle edge cases (jika masih JSON string)
if (is_string($value) && strpos($value, '"') === 0) {
    $decoded = json_decode($value);
    if (json_last_error() === JSON_ERROR_NONE) {
        $value = $decoded;
    }
}

// Step 3: Determine attribute type (dari kriteria, bukan sub_kriteria)
$isTextAttribute = ($kriteria->atribut === 'Text');

// Step 4: Match dan return score
if ($isTextAttribute) {
    // Text comparison
    if (strtolower($value) === strtolower($subKriteria->sub_kriteria)) {
        return (int) $subKriteria->skor_sub_kriteria;
    }
}
```

---

## Implementasi Kriteria C8-C20

### Langkah 1: Buat Kriteria
```sql
INSERT INTO kriterias (kode, nama, bobot, atribut) 
VALUES ('C8', 'Kondisi Mesin', 0.05, 'Text');
```

### Langkah 2: Buat Sub Kriterias
```sql
INSERT INTO sub_kriterias (sub_kriteria, skor_sub_kriteria, by_kriteria, atribut) VALUES
('Sangat Baik', 4, 'Kondisi Mesin', 'Text'),
('Baik', 3, 'Kondisi Mesin', 'Text'),
('Cukup', 2, 'Kondisi Mesin', 'Text'),
('Buruk', 1, 'Kondisi Mesin', 'Text');
```

### Langkah 3: Input Data Motor
```php
$motor->c8 = 'Sangat Baik';
$motor->save();
// Disimpan di DB sebagai: "Sangat Baik" (JSON string)
```

### Langkah 4: SAW Calculate
```php
$sawService->calculateSAW();
// Otomatis include C8 score
```

---

## Tested Scenarios ✅

| Scenario | Value | Expected | Actual | Status |
|----------|-------|----------|--------|--------|
| C7 "Murah" | "Murah" | Score 3 | 3 | ✅ |
| C8 "Sangat Baik" | "Sangat Baik" | Score 4 | 4 | ✅ |
| C6 "Bensin" | "Bensin" | Score 1 | 1 | ✅ |
| C1 149 (Harga) | 149 | Score 4 | 4 | ✅ |
| C7 NULL | NULL | Skip | Skipped | ✅ |

---

## Troubleshooting

### Issue: Double-encoded JSON (`"\"Murah\""`)

**Cause:** Form menyimpan JSON-encoded value di JSON column

**Solution:**
```php
// Di Controller, sebelum save:
$data['c7'] = $request->c7;  // "Murah" - plain string
$data['c8'] = (int)$request->c8;  // atau integer

// Model casting akan handle JSON encoding otomatis
$motor->update($data);
```

### Issue: C8-C20 tidak muncul di form

**Solution:**
```php
// Controller
$kriteria = Kriteria::with('subKriterias')->orderBy('kode')->get();
return view('motor.create', compact('kriteria'));

// View form sudah handle dynamic fields
```

### Issue: Score tidak sesuai

**Checklist:**
- [ ] Atribut kriteria benar? (Text/Cost/Benefit)
- [ ] Sub kriterias sudah dibuat?
- [ ] Format data di DB sesuai?
- [ ] SAWCalculationService pass correct attribute?

---

## Quick Reference

**Format untuk berbagai tipe:**
```
Text:     "Murah", "Bensin", "Sangat Baik"
Numeric:  150, 97608, 2017, 1500, 7
NULL:     NULL (jika belum input)
```

**Decoding:**
```php
$value = $motor->c7;  // Auto-decoded karena casting
// Result: "Murah" (string), 150 (int/float), NULL
```

**Encoding:**
```php
$motor->c7 = "Murah";  // Auto-encoded karena casting
// Stored as: "Murah" (JSON string)
```

---

## Fitur Siap untuk Produksi

✅ C1-C7 sudah fixed dan correct scoring
✅ Form dynamic untuk C8-C20
✅ JSON format consistent
✅ SAWCalculationService robust
✅ Error handling untuk invalid/NULL values
✅ Support unlimited kriteria (C1-C20+)
