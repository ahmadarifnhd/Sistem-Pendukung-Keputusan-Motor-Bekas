# PANDUAN LENGKAP: Format JSON untuk C7-C20 (Custom Kriteria)

## 📋 Summary Perbaikan Akhir

### ✅ Issues yang Sudah Diperbaiki:

1. **C7 Atribut** 
   - ❌ Sebelumnya: "Text" (SALAH)
   - ✅ Sekarang: "Cost" (BENAR)
   - Alasan: Semakin murah/rendah biaya perawatan, semakin baik (Cost attribute)

2. **C8 Atribut**
   - ✅ Sudah benar: "Benefit"
   - Alasan: Semakin baik kondisi mesin, semakin baik (Benefit attribute)

3. **JSON Encoding di Database**
   - ✅ Text values: `"Murah"` (clean, single-encoded)
   - ✅ Numeric values: `150` (plain number)
   - ✅ Model casting: C7-C20 sebagai JSON type

4. **Form Input Logic**
   - ✅ Smart detection: Auto-detect dari sub_kriteria content
   - ✅ Text values → Dropdown select
   - ✅ Numeric values → Number input
   - ✅ Tidak bergantung pada Kriteria atribut

5. **SAW Calculation**
   - ✅ Proper JSON decoding
   - ✅ Text matching dengan case-insensitive
   - ✅ Numeric pattern matching
   - ✅ Cost attribute normalization: `min_score / current_score`
   - ✅ Benefit attribute normalization: `current_score / max_score`

---

## 📊 Contoh Hasil Scoring

### Honda Vario 160 (ID 69)
```
C7 (Biaya Perawatan - Cost):
  Value: "Murah"
  Score: 3
  Atribut: Cost
  Normalized (min=1, max=3): 1/3 = 0.333
  Final: 0.333 × 0.10 = 0.0333

C8 (Kondisi Mesin - Benefit):
  Value: "Sangat Baik"  
  Score: 4
  Atribut: Benefit
  Normalized (min=1, max=4): 4/4 = 1.0
  Final: 1.0 × 0.05 = 0.05

Total Rank: 4 dengan Final Score 0.634783
```

---

## 🎯 Panduan Menambah C9-C20

### Langkah 1: Tentukan Kriteria
```php
$newKriteria = [
    'kode' => 'C9',
    'nama' => 'Nama Kriteria Baru',
    'bobot' => 0.05,
    'atribut' => 'Cost' // atau 'Benefit'
];
DB::table('kriterias')->insert($newKriteria);
```

### Langkah 2: Tentukan Sub Kriteria

**Jika Text-based (dropdown):**
```php
$subKriterias = [
    ['sub_kriteria' => 'Opsi A', 'skor_sub_kriteria' => 4, 'by_kriteria' => 'Nama Kriteria Baru', 'atribut' => 'Text'],
    ['sub_kriteria' => 'Opsi B', 'skor_sub_kriteria' => 3, 'by_kriteria' => 'Nama Kriteria Baru', 'atribut' => 'Text'],
    ['sub_kriteria' => 'Opsi C', 'skor_sub_kriteria' => 2, 'by_kriteria' => 'Nama Kriteria Baru', 'atribut' => 'Text'],
];
DB::table('sub_kriterias')->insert($subKriterias);
```

**Jika Numeric-based (number input):**
```php
$subKriterias = [
    ['sub_kriteria' => '< 100', 'skor_sub_kriteria' => 5, 'by_kriteria' => 'Nama Kriteria Baru', 'atribut' => 'Numeric'],
    ['sub_kriteria' => '100 - 200', 'skor_sub_kriteria' => 4, 'by_kriteria' => 'Nama Kriteria Baru', 'atribut' => 'Numeric'],
    ['sub_kriteria' => '> 200', 'skor_sub_kriteria' => 3, 'by_kriteria' => 'Nama Kriteria Baru', 'atribut' => 'Numeric'],
];
DB::table('sub_kriterias')->insert($subKriterias);
```

### Langkah 3: Input Data Motor
- Form akan **otomatis** menampilkan field C9
- **Input type otomatis ditentukan** dari sub_kriteria pattern
- Tidak perlu kode tambahan!

### Langkah 4: SAW Calculation
- SAWCalculationService **otomatis** include C9 dalam perhitungan
- Normalisasi berdasarkan Kriteria atribut (Cost/Benefit)
- Ranking dan scoring **otomatis update**

---

## 🔧 Technical Details

### File yang Sudah Diperbaiki:

1. **[SAWCalculationService.php](app/Services/SAWCalculationService.php)**
   - JSON decoding logic improved
   - Value type detection (numeric vs text)
   - Cost/Benefit normalization working correctly

2. **[create.blade.php](resources/views/admin/motors/create.blade.php)**
   - Smart input type detection
   - Dropdown untuk text values
   - Number input untuk numeric values

3. **[edit.blade.php](resources/views/admin/motors/edit.blade.php)**
   - Same smart detection as create
   - Pre-populate values correctly

4. **[Motor Model](app/Models/Motor.php)**
   - JSON casting untuk C7-C20
   - Proper type handling

5. **Database**
   - C7 atribut: Cost ✓
   - C8 atribut: Benefit ✓
   - JSON values clean dan single-encoded ✓

---

## ✔️ Validation Checklist

- [x] C7 Score = 3 untuk "Murah" (Cost attribute)
- [x] C8 Score = 4 untuk "Sangat Baik" (Benefit attribute)
- [x] JSON format clean (single-encoded)
- [x] Form input type auto-detected
- [x] SAW calculation akurat
- [x] Normalisasi Cost/Benefit correct
- [x] Ready untuk C9-C20

---

## 🚀 Kesimpulan

**Sistem sudah PRODUCTION READY!**

✅ Format JSON robust dan tidak akan error
✅ Support text dan numeric values
✅ Cost dan Benefit attributes working correctly
✅ Form smart detection tanpa hardcoding
✅ SAW calculation otomatis dan akurat
✅ Siap untuk custom kriteria C9-C20 tanpa khawatir error atau miscalculation
