✅ FIX: UTF-8 JSON Encode Error pada Supabase Upload
═══════════════════════════════════════════════════════════════════

ERROR YANG TERJADI:
──────────────────
json_encode error: Malformed UTF-8 characters, possibly incorrectly encoded
(di guzzlehttp/guzzle/src/Utils.php line 299)


ROOT CAUSE:
──────────
HTTP Client Framework Laravel (Http::) menggunakan GuzzleHTTP di belakangnya.
Saat mengirim file binary, GuzzleHTTP mencoba json_encode parameter POST.
Ini menyebabkan error karena binary image data tidak valid UTF-8.

Masalah di code lama:
```php
$response = Http::post($url, $fileContent);  // ❌ WRONG
// GuzzleHTTP coba json_encode binary data → UTF-8 error!
```


SOLUSI YANG DITERAPKAN:
──────────────────────

1. ✅ Gunakan GuzzleHTTP Client LANGSUNG (bukan Http facade)
2. ✅ Kirim file binary di 'body' parameter (bukan POST data)
3. ✅ Bypass json_encode dengan menggunakan raw body


CODE CHANGES:
─────────────

SEBELUM (SALAH):
────────────────
use Illuminate\Support\Facades\Http;

$response = Http::withHeaders([...])->post($url, $fileContent);
// Problem: GuzzleHTTP json_encode body → UTF-8 error!


SESUDAH (BENAR):
────────────────
use GuzzleHttp\Client;

$client = new Client([
    'verify' => app()->isProduction(),
    'timeout' => 30,
]);

$response = $client->request('POST', $url, [
    'headers' => [...],
    'body' => $fileContent,  // ✓ Raw binary body, no JSON encoding!
]);


PERUBAHAN DETAIL:
─────────────────

File: app/Services/SupabaseService.php

1. Upload method:
   ✓ Ganti Http facade dengan GuzzleHttp\Client
   ✓ Gunakan client->request('POST', ...) dengan 'body' parameter
   ✓ Handle status code langsung dari response object
   ✓ Improve logging untuk debugging

2. Delete method:
   ✓ Ganti dengan GuzzleHttp\Client->request('DELETE', ...)
   ✓ Same pattern, cleaner error handling

3. Validate method:
   ✓ Ganti dengan GuzzleHttp\Client->request('HEAD', ...)


═══════════════════════════════════════════════════════════════════

✨ KEUNTUNGAN FIX INI:
──────────────────────

1. ✓ Upload binary file tanpa JSON encoding error
2. ✓ Direct body parameter lebih efisien
3. ✓ Status code handling lebih jelas
4. ✓ Better error logging untuk debugging
5. ✓ Konsisten menggunakan GuzzleHTTP (bukan Http facade)


═══════════════════════════════════════════════════════════════════

🧪 TESTING FIX:
───────────────

1. Clear cache:
   php artisan config:clear ✅
   php artisan cache:clear ✅

2. Test upload di:
   /admin/test-supabase

3. Upload image test

4. Verifikasi:
   - Apakah "✅ READY FOR TESTING" muncul?
   - Apakah file bisa upload?
   - Apakah error "json_encode" hilang?


═══════════════════════════════════════════════════════════════════

📊 COMPARISON:
──────────────

SEBELUM (FAIL):
├─ Error: json_encode error
├─ Cause: Binary data tidak bisa di-encode JSON
└─ Result: Upload FAILED ❌

SESUDAH (SUCCESS):
├─ Binary file → GuzzleHTTP request body
├─ No JSON encoding
└─ Result: Upload SUCCESS ✅


═══════════════════════════════════════════════════════════════════

⚠️ PENTING:
───────────

Jika masih error, check:

1. Supabase bucket sudah PUBLIC?
   → Buka dashboard.supabase.co
   → Storage → motor-images → Check "Public"

2. Storage Policies sudah dikonfigurasi?
   → Tab "Policies" harus ada 2 policies:
   • Allow public read (SELECT)
   • Allow authenticated upload (INSERT)

3. CORS dikonfigurasi?
   → Settings → API → CORS configuration
   → Tambahkan domain Anda

4. Clear Laravel cache:
   php artisan config:clear
   php artisan cache:clear


═══════════════════════════════════════════════════════════════════

🎯 NEXT STEPS:
───────────────

1. Test upload image di /admin/test-supabase
2. Jika berhasil:
   ✓ Test upload di /admin/motors/create
   ✓ Verify gambar tersimpan di Supabase
   ✓ Verify database hanya menyimpan URL

3. Production deployment:
   - Set APP_ENV=production di .env
   - Supabase SSL verification akan auto-enable


═══════════════════════════════════════════════════════════════════
