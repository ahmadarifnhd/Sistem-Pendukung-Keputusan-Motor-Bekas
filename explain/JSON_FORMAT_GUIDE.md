# Format JSON untuk Kolom C7-C20 (Custom Kriteria)

## Aturan Format Data

### 1. **Text Attribute** (Bahan Bakar, Biaya Perawatan, dll)
**Format**: JSON string dengan single value
```json
"Murah"
"Solar"
"Bensin"
```
**Cara simpan di database**: 
```php
json_encode("Murah")  // Hasil: "\"Murah\""
```

**Cara retrieve dari database**:
```php
json_decode($value)  // Input: "\"Murah\"" → Output: "Murah"
```

---

### 2. **Numeric Attribute** (Harga, Kilometer, Tahun, CC, Penumpang)
**Format**: JSON number (tanpa tanda kutip)
```json
150
97608
2017
1500
7
```

**Cara simpan di database**:
```php
json_encode(150)  // Hasil: 150
```

**Cara retrieve dari database**:
```php
json_decode($value)  // Input: 150 → Output: 150
```

---

### 3. **Boolean Attribute** (Jika ada di masa depan)
**Format**: JSON boolean
```json
true
false
```

---

## Contoh Data di Database

| ID | Nama Motor | C1 (Harga) | C2 (KM) | C6 (BBM) | C7 (Biaya Perawatan) | C8 (Custom) |
|----|------------|-----------|---------|----------|----------------------|------------|
| 69 | Honda Vario 160 | 149 | 97608 | "\"Bensin\"" | "\"Murah\"" | 75000 |
| 68 | Honda Vario 160 | 148 | 14354 | "\"Bensin\"" | NULL | NULL |

---

## Update Strategy

### Before (Current - SALAH):
```
c7 = "\"Murah\""  // Double-encoded, menyebabkan error
```

### After (Fixed - BENAR):
```
c7 = "Murah"      // Single-encoded text
c8 = 75000        // Plain numeric value
```

---

## Validasi di Form (create.blade.php / edit.blade.php)

```php
// Untuk criteria dengan atribut TEXT:
// Input: select dropdown atau text input
// Simpan: json_encode($value)

// Untuk criteria dengan atribut NUMERIC:
// Input: number input
// Simpan: json_encode((float|int)$value)

// Untuk criteria dengan atribut BENEFIT/COST:
// Input: number input
// Simpan: json_encode((float|int)$value)
```

---

## Handling di SAWCalculationService

```php
// Decode JSON value dengan benar
$value = $motor->$fieldName;  // Bisa "\"Murah\"" atau 150 atau NULL

// Step 1: Decode JSON
$decoded = json_decode($value);

// Step 2: Tentukan tipe
if (is_string($decoded)) {
    // Text attribute - gunakan string comparison
} elseif (is_numeric($decoded)) {
    // Numeric attribute - gunakan numeric comparison
} else {
    // NULL atau invalid - skip
}
```

---

## Testing Scenarios

✅ Text value: "Murah", "Normal", "Mahal", "Bensin", "Solar"
✅ Numeric value: 150, 97608, 2017, 1500, 7
✅ NULL value: Jika kriteria C8-C20 belum diisi
✅ Invalid: Harus handle dengan graceful (return default score)
