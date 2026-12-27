🔴 FIX: Row-Level Security Policy Error
═══════════════════════════════════════════════════════════════════

ERROR:
──────
"new row violates row-level security policy"
Status: 403 Unauthorized

PENYEBAB:
─────────
Upload berhasil terhubung ke Supabase (SSL ✅)
TAPI Storage Policies tidak allow INSERT operation

RLS policy tidak mengizinkan upload file ke bucket


═══════════════════════════════════════════════════════════════════

✅ SOLUSI: Setup Storage Policies dengan BENAR
──────────────────────────────────────────────

LANGKAH 1: Verifikasi Bucket adalah PUBLIC
───────────────────────────────────────────

1. Buka: https://app.supabase.com
2. Project: nmjloelvqyigmmifdlkc
3. Menu: Storage
4. Klik bucket "motor-images"
5. Lihat di info:
   ├─ Pilihan "Public bucket" harus CHECKED ✅
   └─ Jika belum, edit settings → Check "Public bucket"


LANGKAH 2: Setup Storage Policies (PENTING!)
──────────────────────────────────────────────

1. Di bucket "motor-images"
2. Klik tab "Policies"
3. Klik "New Policy" atau "+ Create Policy"

POLICY #1: Allow Public Read
──────────────────────────────
Settings:
├─ Target roles: PUBLIC
├─ Allowed operations: SELECT (check)
├─ USING expression: true
└─ WITH expression: (leave empty)

SQL:
```sql
CREATE POLICY "allow public read" 
ON storage.objects FOR SELECT 
TO public 
USING (bucket_id = 'motor-images');
```

Atau via UI:
├─ Policy name: "allow public read"
├─ Operation: SELECT
├─ Role: public
├─ Using: true
└─ Save


POLICY #2: Allow Public Upload (PENTING!)
────────────────────────────────────────────
Settings:
├─ Target roles: PUBLIC
├─ Allowed operations: INSERT (check)
├─ USING expression: true
└─ WITH expression: (bucket_id = 'motor-images')

SQL:
```sql
CREATE POLICY "allow public insert" 
ON storage.objects FOR INSERT 
TO public 
WITH (bucket_id = 'motor-images');
```

Atau via UI:
├─ Policy name: "allow public insert"
├─ Operation: INSERT
├─ Role: public
├─ Using: true
├─ With: bucket_id = 'motor-images'
└─ Save


POLICY #3: Allow Public Delete
────────────────────────────────
Settings:
├─ Target roles: PUBLIC
├─ Allowed operations: DELETE (check)
├─ USING expression: true
└─ WITH expression: (leave empty)

SQL:
```sql
CREATE POLICY "allow public delete" 
ON storage.objects FOR DELETE 
TO public 
USING (bucket_id = 'motor-images');
```


═══════════════════════════════════════════════════════════════════

📋 STEP-BY-STEP DI SUPABASE DASHBOARD:
──────────────────────────────────────

1. Login ke https://app.supabase.com
2. Select project: nmjloelvqyigmmifdlkc
3. Menu: Storage (sidebar kiri)
4. Pilih bucket: motor-images
5. Klik tab: "Policies"
6. Lihat daftar policies:
   Harusnya ada 3 policies:
   ├─ allow public read ✅
   ├─ allow public insert ✅
   └─ allow public delete ✅
7. Jika belum ada, buat satu per satu

UNTUK MEMBUAT POLICY:
├─ Klik "+ New Policy"
├─ Pilih "Create a policy from scratch"
├─ Isi settings sesuai di atas
└─ Klik "Review" → "Save policy"


═══════════════════════════════════════════════════════════════════

⚠️ COMMON MISTAKES:
───────────────────

❌ SALAH: Bucket masih "Private"
✅ BENAR: Bucket harus "Public"

❌ SALAH: Tidak ada policy INSERT
✅ BENAR: Harus ada policy INSERT untuk allow upload

❌ SALAH: Policy WITH expression kosong
✅ BENAR: INSERT policy harus WITH (bucket_id = 'motor-images')

❌ SALAH: Role pilihan "authenticated"
✅ BENAR: Role harus "public" untuk allow siapa saja upload


═══════════════════════════════════════════════════════════════════

🧪 TEST SETELAH SETUP:
──────────────────────

1. Selesaikan setup policies di Supabase (5 menit)

2. Clear Laravel cache:
   php artisan config:clear

3. Buka: http://localhost:8000/admin/test-supabase

4. Upload test image

5. Expected result:
   ✅ Success dengan URL
   atau
   ✅ Error berbeda (bukan RLS error)


═══════════════════════════════════════════════════════════════════

📸 VISUAL GUIDE:
────────────────

Di Supabase Dashboard:

Storage
  └─ motor-images (bucket)
     ├─ Settings
     │  └─ Public bucket: ✅ CHECKED
     │
     └─ Policies (tab)
        ├─ allow public read ✅
        ├─ allow public insert ✅
        └─ allow public delete ✅


═══════════════════════════════════════════════════════════════════

✨ CHECKLIST SEBELUM TEST:
──────────────────────────

Di Supabase:
├─ [ ] Bucket "motor-images" ada
├─ [ ] Bucket setting: "Public bucket" ✅ CHECKED
├─ [ ] Policy "allow public read" ✅ ada
├─ [ ] Policy "allow public insert" ✅ ada
├─ [ ] Policy "allow public delete" ✅ ada

Di Laravel:
├─ [ ] SSL disabled ✅ 'verify' => false
├─ [ ] Cache cleared ✅ php artisan config:clear
└─ [ ] Credentials di .env ✅ SUPABASE_* diisi

Test:
├─ [ ] /admin/test-supabase bisa diakses
├─ [ ] Upload test image
└─ [ ] Terima SUCCESS atau error berbeda


═══════════════════════════════════════════════════════════════════

🎯 JIKA MASIH ERROR 403:
────────────────────────

1. Refresh page (Ctrl+F5 hard refresh)
2. Coba incognito mode
3. Verifikasi policies:
   ├─ Tab Policies di bucket motor-images
   ├─ Pastikan ada 3 policies
   ├─ Klik detail, pastikan settings benar
   └─ Jika ada yang salah, delete & buat ulang
4. Tunggu 2-5 menit agar sync
5. Test lagi


═══════════════════════════════════════════════════════════════════

💡 NOTES:
─────────

1. RLS (Row-Level Security) adalah Supabase feature
   untuk control siapa yang bisa akses storage

2. Policies perlu explicit permission untuk setiap operation
   ├─ SELECT (read)
   ├─ INSERT (upload)
   ├─ UPDATE (replace)
   └─ DELETE (delete)

3. Role "public" = siapa saja bisa akses (tanpa login)
   Role "authenticated" = hanya yang login


═══════════════════════════════════════════════════════════════════
