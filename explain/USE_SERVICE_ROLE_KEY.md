🔧 SOLUTION: Use Service Role Secret Key Instead of Anon Key
═══════════════════════════════════════════════════════════════════

PROBLEM:
────────
Masih error RLS policy meski sudah dikonfigurasi.
Anon Key tidak memiliki permission yang cukup untuk upload.


SOLUTION:
─────────
Gunakan Service Role Secret Key (bukan Anon Key)
Service Role key memiliki full permissions untuk storage operations.


═══════════════════════════════════════════════════════════════════

📝 LANGKAH 1: Dapatkan Service Role Secret Key
───────────────────────────────────────────────

1. Buka: https://app.supabase.com
2. Select project: nmjloelvqyigmmifdlkc
3. Menu: Settings (gear icon di sidebar)
4. Klik: "API" (atau "API Tokens")
5. Cari section: "Project API Keys"
   Anda akan melihat 2 keys:
   ├─ anon public (sekarang pakai ini) ← Anon Key
   └─ service_role (secret) ← Service Role Key ⭐ GUNAKAN INI

6. Copy Service Role Secret Key (jangan anon key!)
   Kelihatannya seperti ini:
   eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3M...


═══════════════════════════════════════════════════════════════════

📝 LANGKAH 2: Update .env dengan Service Role Key
──────────────────────────────────────────────────

File: .env

UBAH:
SUPABASE_KEY=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5tamxvZWx2cXlpZ21taWZkbGtjIiwicm9sZSI6ImFub24i...

MENJADI:
SUPABASE_KEY=<paste service_role secret key di sini>

⚠️ PENTING: 
├─ Ganti dengan Secret Key yang Anda copy dari Supabase
├─ Jangan hapus quotes
└─ Save .env file


═══════════════════════════════════════════════════════════════════

📝 LANGKAH 3: Clear Cache & Test
────────────────────────────────

Di terminal:
```bash
php artisan config:clear
php artisan cache:clear
```

Buka: http://localhost:8000/admin/test-supabase
Upload test image → Seharusnya SUKSES ✅


═══════════════════════════════════════════════════════════════════

🔐 SECURITY NOTE:
─────────────────

Service Role Secret Key = SENSITIVE DATA
├─ Jangan share ke public
├─ Jangan push ke Git
├─ Hanya untuk backend server
└─ Lebih powerful dari Anon key

Untuk production:
├─ Jangan hardcode key di source code
├─ Gunakan environment variable
├─ Store di secure vault
└─ Rotate keys secara berkala


═══════════════════════════════════════════════════════════════════

❓ APA PERBEDAAN KEY?

Anon Key (sekarang pakai):
├─ Public, bisa di-expose
├─ Limited permissions
├─ Controlled oleh RLS policies
├─ Untuk frontend/client

Service Role Key:
├─ Secret, jangan di-expose
├─ Full permissions
├─ Bypass RLS policies
├─ Untuk backend server


═══════════════════════════════════════════════════════════════════

🧪 TESTING:
───────────

1. Setelah update .env dengan Service Role Key
2. Clear cache
3. Test di /admin/test-supabase
4. Upload image

Expected result:
✅ Success dengan URL
✅ File ada di Supabase Storage


═══════════════════════════════════════════════════════════════════

✨ CATATAN:
───────────

Dengan Service Role Key:
├─ Upload akan bypass RLS policies
├─ Tidak perlu worry tentang policies untuk upload
├─ Akan berhasil

Untuk production best practice:
├─ Tetap setup RLS policies
├─ Gunakan Anon key di frontend
├─ Gunakan Service Role key hanya di backend
└─ Implement proper authorization logic


═══════════════════════════════════════════════════════════════════
