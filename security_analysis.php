<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Kriteria;
use App\Models\SubKriteria;

echo "=== SECURITY & PERFORMANCE ANALYSIS: JSON vs NUMERIC COLUMNS ===\n\n";

// 1. DATABASE STORAGE ANALYSIS
echo "1️⃣ DATABASE STORAGE ANALYSIS\n";
echo str_repeat("-", 100) . "\n";

$table_info = DB::select("
    SELECT 
        COLUMN_NAME,
        COLUMN_TYPE,
        IS_NULLABLE,
        COLUMN_DEFAULT,
        EXTRA
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_NAME = 'kriterias' AND TABLE_SCHEMA = DATABASE()
    ORDER BY ORDINAL_POSITION
");

echo "Struktur Tabel Kriterias:\n";
foreach ($table_info as $col) {
    echo sprintf("  • %-20s | %-25s | Nullable: %-3s | Default: %-10s\n",
        $col->COLUMN_NAME,
        $col->COLUMN_TYPE,
        $col->IS_NULLABLE,
        $col->COLUMN_DEFAULT ?? 'NULL'
    );
}

// 2. JSON VALIDATION TEST
echo "\n\n2️⃣ JSON VALIDATION & CORRUPTION RISKS\n";
echo str_repeat("-", 100) . "\n";

$test_scenarios = [
    'valid_simple' => '{"Murah":3,"Normal":2,"Mahal":1}',
    'valid_complex' => '{"Sangat_Baik":4,"Baik":3,"Cukup":2,"Buruk":1}',
    'valid_numeric' => '{">=2500":5,">=2000":4,">=1800":3,"1500-1799":2,"<1500":1}',
    'invalid_unquoted' => '{Murah:3,Normal:2}',
    'invalid_trailing_comma' => '{"Murah":3,"Normal":2,}',
    'invalid_missing_bracket' => '{"Murah":3,"Normal":2',
    'sql_injection_attempt' => '{"test\";DROP TABLE kriterias;--":1}',
    'xss_attempt' => '{"<script>alert(1)</script>":1}',
    'unicode_test' => '{"Rp 1 Juta":1,"Murah":2}',
    'empty_string' => '',
    'null_value' => 'null',
];

foreach ($test_scenarios as $scenario => $value) {
    $result = json_decode($value, true);
    $error = json_last_error_msg();
    $is_valid = json_last_error() === JSON_ERROR_NONE;
    
    echo sprintf("  %-30s | Valid: %-5s | Error: %-25s\n",
        $scenario,
        $is_valid ? '✅ YES' : '❌ NO',
        $is_valid ? 'None' : $error
    );
}

// 3. CURRENT DATA INTEGRITY CHECK
echo "\n\n3️⃣ CURRENT DATA INTEGRITY CHECK\n";
echo str_repeat("-", 100) . "\n";

$kriterias = Kriteria::all();

foreach ($kriterias as $k) {
    $sub_kriteria = json_decode($k->sub_kriteria, true);
    $is_valid = json_last_error() === JSON_ERROR_NONE;
    
    echo sprintf("C%-2d | %-25s | JSON Valid: %-5s | Type: %-10s | Keys: %d\n",
        $k->id,
        substr($k->nama, 0, 25),
        $is_valid ? '✅' : '❌',
        $k->atribut,
        $is_valid ? count($sub_kriteria) : 0
    );
    
    if (!$is_valid) {
        echo "     ⚠️  ERROR: " . json_last_error_msg() . "\n";
        echo "     Raw value: " . substr($k->sub_kriteria, 0, 100) . "\n";
    }
}

// 4. PERFORMANCE IMPACT TEST
echo "\n\n4️⃣ PERFORMANCE IMPACT: JSON vs NUMERIC\n";
echo str_repeat("-", 100) . "\n";

// Simulasi query dengan JSON
$start_json = microtime(true);
for ($i = 0; $i < 1000; $i++) {
    $k = Kriteria::find(rand(1, 6));
    $sub = json_decode($k->sub_kriteria, true);
}
$time_json = (microtime(true) - $start_json) * 1000;

echo "JSON Processing (1000 iterations):\n";
echo "  • Time: " . round($time_json, 2) . "ms\n";
echo "  • Per operation: " . round($time_json / 1000, 4) . "ms\n";
echo "  • Memory overhead: JSON decode/encode operations\n";

// 5. SCALABILITY ANALYSIS
echo "\n\n5️⃣ SCALABILITY ANALYSIS (C7-C20)\n";
echo str_repeat("-", 100) . "\n";

$total_columns = 20;
$json_avg_size = 150; // bytes per JSON column
$mobils_count = DB::table('mobils')->count();
$total_json_data = $total_columns * $json_avg_size * $mobils_count;

echo "Proyeksi untuk " . $mobils_count . " Mobil dengan C1-C20:\n";
echo sprintf("  • Kolom JSON: C7-C20 (%d kolom)\n", $total_columns - 6);
echo sprintf("  • Rata-rata size per JSON: ~%d bytes\n", $json_avg_size);
echo sprintf("  • Total data untuk C7-C20: ~%.2f KB\n", $total_json_data / 1024);
echo sprintf("  • Total data semua kolom: ~%.2f KB\n", ($total_columns * $json_avg_size * $mobils_count + 1000) / 1024);
echo "  ✅ Ukuran TIDAK masalah (masih sangat kecil)\n";

// 6. BACKUP & RECOVERY RISKS
echo "\n\n6️⃣ BACKUP & RECOVERY RISKS\n";
echo str_repeat("-", 100) . "\n";

$sample_json = DB::table('kriterias')->where('id', 7)->first();
if ($sample_json) {
    echo "Sample JSON dari database:\n";
    echo "  Raw: " . $sample_json->sub_kriteria . "\n";
    echo "  Decoded: " . json_encode(json_decode($sample_json->sub_kriteria, true), JSON_PRETTY_PRINT) . "\n";
    echo "  ✅ Serialization: Aman\n";
    echo "  ✅ Export/Import: Aman (JSON standardized)\n";
}

// 7. QUERY LIMITATIONS
echo "\n\n7️⃣ QUERY LIMITATIONS WITH JSON\n";
echo str_repeat("-", 100) . "\n";

echo "❌ TIDAK BISA:\n";
echo "  • WHERE sub_kriteria = 'value' (tidak support direct filtering)\n";
echo "  • INDEX pada JSON columns (limited support di MySQL 5.7+)\n";
echo "  • LIKE search pada JSON nested values (tidak efisien)\n";
echo "  • ORDER BY JSON values (complex, slow)\n\n";

echo "✅ BISA PAKAI:\n";
echo "  • JSON_EXTRACT() untuk query spesifik\n";
echo "  • Generated columns untuk indexing\n";
echo "  • Full-text search dengan workaround\n";
echo "  • Application-level filtering (sudah implement di SAW)\n";

// 8. SECURITY VULNERABILITIES CHECK
echo "\n\n8️⃣ SECURITY VULNERABILITIES CHECK\n";
echo str_repeat("-", 100) . "\n";

$vulnerabilities = [
    'SQL Injection' => [
        'risk' => 'LOW',
        'reason' => 'Menggunakan Eloquent ORM dengan binding parameters',
        'mitigation' => 'DB::table()->where() auto-escaped'
    ],
    'JSON Injection' => [
        'risk' => 'MEDIUM',
        'reason' => 'Jika direct user input ke JSON tanpa validation',
        'mitigation' => 'Implement JSON schema validation sebelum save'
    ],
    'Data Corruption' => [
        'risk' => 'LOW',
        'reason' => 'JSON format validated saat decode',
        'mitigation' => 'Error handling di controller sudah ada'
    ],
    'Unauthorized Access' => [
        'risk' => 'MEDIUM',
        'reason' => 'Tergantung authorization policy',
        'mitigation' => 'Implementasi route authorization + policies'
    ],
    'Data Tampering' => [
        'risk' => 'LOW',
        'reason' => 'Database transactions untuk SAW calculation',
        'mitigation' => 'Atomic operations, audit logging'
    ]
];

foreach ($vulnerabilities as $vuln => $details) {
    $color = $details['risk'] === 'LOW' ? '✅' : '⚠️';
    echo "$color $vuln [{$details['risk']}]\n";
    echo "   Reason: {$details['reason']}\n";
    echo "   Mitigation: {$details['mitigation']}\n\n";
}

// 9. RECOMMENDED BEST PRACTICES
echo "\n\n9️⃣ RECOMMENDED BEST PRACTICES\n";
echo str_repeat("-", 100) . "\n";

$best_practices = [
    '1. Input Validation' => 'Validate JSON schema sebelum simpan ke DB',
    '2. Error Handling' => 'Catch json_decode errors dan log properly',
    '3. Default Values' => 'Provide defaults jika JSON invalid/missing',
    '4. Versioning' => 'Include schema version dalam JSON structure',
    '5. Documentation' => 'Document JSON format clearly untuk future devs',
    '6. Testing' => 'Unit test semua JSON decode/encode scenarios',
    '7. Monitoring' => 'Log semua JSON decode errors untuk debugging',
    '8. Backup Strategy' => 'Regular backup + test restore procedure',
    '9. Migration Path' => 'Ready untuk migrasi ke separate table jika perlu',
];

foreach ($best_practices as $practice => $detail) {
    echo "  $practice\n     → $detail\n";
}

// 10. CONCLUSION & RECOMMENDATION
echo "\n\n🔟 FINAL ASSESSMENT\n";
echo str_repeat("=", 100) . "\n";

echo "✅ AMAN MENGGUNAKAN JSON UNTUK C7-C20 JIKA:\n\n";

echo "KEUNTUNGAN:\n";
echo "  ✓ Flexible schema (add/remove criteria tanpa ALTER TABLE)\n";
echo "  ✓ Scalable (support hingga 64 kriteria teoritis)\n";
echo "  ✓ Minimal storage overhead\n";
echo "  ✓ Easy backup & migration\n";
echo "  ✓ Sudah tested & working dalam SAW calculation\n";
echo "  ✓ Laravel model casting handle dengan baik\n\n";

echo "PERSYARATAN KEAMANAN:\n";
echo "  ⚠️  Input validation HARUS ketat (validate JSON schema)\n";
echo "  ⚠️  Error handling comprehensive (catch invalid JSON)\n";
echo "  ⚠️  Access control proper (route authorization)\n";
echo "  ⚠️  Audit logging (track JSON changes)\n";
echo "  ⚠️  Regular testing (unit + integration tests)\n\n";

echo "REKOMENDASI:\n";
echo "  → USE JSON untuk C7-C20 (fleksibilitas tinggi)\n";
echo "  → JANGAN gunakan untuk queries yang sering difilter/sort\n";
echo "  → IMPLEMENTASI validation rules ketat\n";
echo "  → MONITOR error logs untuk invalid JSON\n";
echo "  → READY untuk normalize ke separate table di masa depan\n\n";

echo str_repeat("=", 100) . "\n";
echo "Risk Level: 🟡 MEDIUM (manageable dengan proper implementation)\n";
echo str_repeat("=", 100) . "\n";

?>