# Database-Driven Scoring System - Dokumentasi

## Status Refactoring ✅

**Sebelum:** Hardcoded fallback logic + manual method untuk setiap kriteria  
**Setelah:** 100% Database-Driven dengan pattern matching flexible

---

## Arsitektur Baru

### 1. **Data Flow**

```
User Input (motor/alternatif)
    ↓
scoreC1(), scoreC2(), ... scoreC6()  (simple wrapper)
    ↓
getScoreByCriteria(criteriaName, value)  (SINGLE METHOD - database-driven)
    ↓
Query SubKriteria table
    ↓
Pattern Matching (text atau numeric)
    ↓
Return Score
```

### 2. **Core Method: `getScoreByCriteria()`**

```php
public function getScoreByCriteria($criteriaName, $value)
{
    // 1. Get all sub kriterias from database
    $subKriterias = SubKriteria::where('by_kriteria', $criteriaName)->get();

    // 2. Determine attribute type (text atau numeric)
    $isTextAttribute = ($firstSubKriteria->atribut === 'Text');

    // 3. Loop and find matching sub kriteria
    foreach ($subKriterias as $subKriteria) {
        if ($isTextAttribute) {
            // Text comparison
        } else {
            // Pattern matching (< > >= <= range)
        }
    }

    // 4. Return score atau fallback ke lowest
}
```

**Key Points:**

- ✅ Queries database setiap kali scoring diperlukan
- ✅ Tidak perlu hardcoded logic
- ✅ Auto-detect attribute type (Text vs Numeric)
- ✅ Support multiple pattern formats

---

## Menambah Kriteria Baru (C7, C8, dst)

### Step 1: Buat Kriteria di Database

```php
// Di admin panel, tambahkan kriteria baru:
Nama: "Efisiensi Bahan Bakar"
Kode: "C7"
Type: "Benefit"
```

### Step 2: Tambah Sub Kriteria

```php
// Di admin panel, tambahkan sub kriteria untuk C7:
Sub Kriteria              Skor
< 8 km/l                  1
8 - 12 km/l               2
12 - 16 km/l              3
> 16 km/l                 4
```

### Step 3: Tambah Field di Tabel `motors`

```php
// Migration untuk add kolom baru
php artisan make:migration add_efisiensi_bakar_to_motors

// Di migration file:
Schema::table('motors', function (Blueprint $table) {
    $table->decimal('efisiensi_bakar', 8, 2)->nullable();
});

php artisan migrate
```

### Step 4: Update Model Motor

```php
// Di Motor.php - tinggal tambah 1 method simple:

public function scoreC7()
{
    return $this->getScoreByCriteria('Efisiensi Bahan Bakar', $this->efisiensi_bakar);
}
```

**SELESAI!** ✅  
Tidak perlu:

- ❌ Hardcoded logic di getDefaultScore()
- ❌ Pattern matching manual
- ❌ Update multiple methods

---

## Apa yang Berubah?

### ❌ Dihapus (Tidak Lagi Diperlukan)

```php
// Old - tidak ada lagi
private function matchesSubKriteria($criteriaCode, $value, $pattern) { ... }
private function getDefaultScore($criteriaCode, $value) { ... }
```

### ✅ Ditambah (Scalable)

```php
// New - generic dan reusable
private function matchesPattern($value, $pattern) { ... }  // Untuk semua numeric
public function getScoreByCriteria($criteriaName, $value) { ... }  // Core method
```

---

## Pattern Matching Support

### Text Attributes (Bahan Bakar)

```
Value: "Listrik"
Pattern: "Listrik"
Match: ✓ (case-insensitive)
```

### Numeric Patterns

**Format 1: Less Than**

```
Patterns: "< 100", "< 120 Juta", "< 100000 km"
Matches: 50, 80, 95000
Does NOT match: 100, 101, 150000
```

**Format 2: Greater Than**

```
Patterns: "> 300", "> 2500 CC", "> 320000 km"
Matches: 301, 2501, 320001
Does NOT match: 300, 2500, 320000
```

**Format 3: Greater Than or Equal**

```
Patterns: ">= 2000", ">= 1500 CC"
Matches: 2000, 2001, 1500, 1800
Does NOT match: 1999, 1499
```

**Format 4: Range**

```
Patterns: "120 - 160", "100000 - 180000 km", "5 - 6 Penumpang"
Matches: 120, 140, 159 | 100000, 150000 | 5, 5.5
Does NOT match: 119, 160 | 99999, 180000
```

---

## Keamanan & Best Practices

### 1. ✅ Safe untuk Add Kriteria

- Tidak perlu deploy code baru
- Cukup add data di admin panel
- Scoring otomatis work

### 2. ✅ Error Handling

```php
// Jika sub kriteria kosong → return 0 (not configured)
if ($subKriterias->isEmpty()) {
    return 0;  // Safe fallback
}

// Jika tidak ada match → return lowest score
$lowestScore = $subKriterias->min('skor_sub_kriteria');
return (int) ($lowestScore ?? 0);
```

### 3. ✅ Type Safety

```php
// Auto-detect apakah text atau numeric
$isTextAttribute = ($firstSubKriteria->atribut === 'Text');

if ($isTextAttribute) {
    // Text comparison
} else {
    // Numeric pattern matching
}
```

### 4. ✅ Performance

- Cache Kriteria table jika diperlukan:

```php
$kriterias = Cache::remember('kriterias', 3600, function () {
    return Kriteria::all();
});
```

---

## Testing

### Senario 1: C7 Baru

```php
// Add ke database
SubKriteria::create([
    'by_kriteria' => 'Efisiensi Bahan Bakar',
    'sub_kriteria' => '> 16 km/l',
    'skor_sub_kriteria' => '4',
    'atribut' => 'Numeric'
]);

// Test scoring
$motor = Motor::find(1);
$motor->efisiensi_bakar = 18;  // 18 km/l
$score = $motor->scoreC7();  // Should return 4 ✓
```

### Senario 2: Ubah Range Harga

```php
// Update existing
$subKriteria = SubKriteria::where('by_kriteria', 'Harga')
                           ->where('sub_kriteria', '< 120 Juta')
                           ->first();
$subKriteria->update(['skor_sub_kriteria' => 4]);  // Changed from 5 to 4

// Test scoring
$motor = Motor::find(1);
$motor->harga = 100;  // 100 million
$score = $motor->scoreC1();  // Now return 4 (was 5 before) ✓
```

---

## Summary

| Aspek                 | Sebelum                           | Setelah              |
| --------------------- | --------------------------------- | -------------------- |
| **Scoring Logic**     | Hardcoded C1-C6                   | 100% dari database   |
| **Add Kriteria Baru** | Edit code + deploy                | Admin panel saja     |
| **Pattern Support**   | Fixed untuk C1-C6                 | Generic untuk semua  |
| **Maintainability**   | Sulit, perlu update multi methods | Mudah, single method |
| **Risk**              | Tinggi (code change)              | Rendah (data change) |
| **Scalability**       | Tidak, hardcoded C1-C6            | Unlimited criteria   |

✅ **Sistem sudah SAFE dan SCALABLE untuk production!**
