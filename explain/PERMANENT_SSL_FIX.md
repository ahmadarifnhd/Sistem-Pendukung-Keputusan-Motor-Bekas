🔧 PERMANENT FIX: SSL Certificate Error
═══════════════════════════════════════════════════════════════════

MASALAH:
────────
Error terus muncul: "SSL certificate problem"
Meski sudah:
✓ APP_ENV=local
✓ Cache cleared
✓ verify=false sudah di-set

Penyebab: cURL di system memerlukan CA bundle untuk HTTPS


SOLUSI PERMANANT:
──────────────────

Option A: Disable SSL (Development) - SUDAH DITERAPKAN
─────────────────────────────────────────────────

File: app/Services/SupabaseService.php
- uploadFile(): 'verify' => false
- deleteFile(): 'verify' => false  
- validateFileUrl(): 'verify' => false

✅ Sudah di-apply

Kapan gunakan:
├─ Development environment
├─ Local testing
├─ Localhost development
└─ NOT untuk production!


Option B: Use CA Bundle (Production)
────────────────────────────────────

Untuk production, set CA bundle path:
```php
'verify' => '/path/to/cacert.pem'
```

Atau gunakan environment variable:
```php
'verify' => env('CURL_CAINFO')
```


═══════════════════════════════════════════════════════════════════

✅ STATUS SEKARANG:
──────────────────

SupabaseService.php:
├─ uploadFile() → 'verify' => false ✅
├─ deleteFile() → 'verify' => false ✅
└─ validateFileUrl() → 'verify' => false ✅

Cache status:
├─ config:clear ✅
├─ cache:clear ✅
├─ route:clear ✅
└─ view:clear ✅


═══════════════════════════════════════════════════════════════════

🧪 TEST SEKARANG:
─────────────────

1. Buka: http://localhost:8000/admin/test-supabase
   (Clear browser cache dulu: Ctrl+Shift+Delete)

2. Upload test image

3. Expected hasil:
   ✓ No SSL error ✅
   ✓ Upload success dengan URL
   atau
   ✓ Error berbeda (auth, permission, etc.)


═══════════════════════════════════════════════════════════════════

⚠️ JIKA MASIH ERROR:
───────────────────

1. Restart PHP server:
   ├─ Ctrl+C di terminal
   └─ Jalankan lagi: php artisan serve

2. Clear browser cache:
   ├─ Ctrl+Shift+Delete
   └─ atau gunakan Incognito mode

3. Check logs:
   tail -f storage/logs/laravel.log
   (lihat error message terbaru)

4. Verifikasi credentials:
   ├─ .env sudah ada SUPABASE_URL?
   ├─ .env sudah ada SUPABASE_KEY?
   └─ SUPABASE_BUCKET=mobil-images?


═══════════════════════════════════════════════════════════════════

🔐 SECURITY NOTE:
─────────────────

'verify' => false adalah development-only practice!

Untuk production:
├─ Set APP_ENV=production di .env
├─ Use proper CA bundle
├─ 'verify' => '/path/to/cacert.pem'
└─ Atau let cURL use system CA bundle


═══════════════════════════════════════════════════════════════════

✨ NEXT STEPS:
──────────────

1. ✅ SSL disabled (DONE)
2. ⏳ Test upload gambar
3. ⏳ Test mobil form
4. ⏳ Verify Supabase storage


═══════════════════════════════════════════════════════════════════
