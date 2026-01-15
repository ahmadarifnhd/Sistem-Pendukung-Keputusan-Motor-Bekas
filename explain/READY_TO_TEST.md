🎯 RINGKASAN: APAKAH BOLEH TEST SEKARANG?
═══════════════════════════════════════════════════════════════════

JAWABAN: ❌ JANGAN DULU!

Anda sudah memasukkan credentials ke .env, namun masih ada 3 konfigurasi 
penting di Supabase yang HARUS diselesaikan terlebih dahulu.


═══════════════════════════════════════════════════════════════════

✅ APA YANG SUDAH SELESAI:
──────────────────────────

1. Laravel Code:
   ✓ SupabaseService dibuat (upload, delete, replace)
   ✓ MobilController diupdate untuk gunakan Supabase
   ✓ Blade templates diupdate untuk handle URL Supabase
   ✓ AppServiceProvider dikonfigurasi
   ✓ TestSupabaseController dibuat untuk testing

2. Environment Variables:
   ✓ SUPABASE_URL sudah diisi
   ✓ SUPABASE_KEY sudah diisi
   ✓ SUPABASE_BUCKET=mobil-images
   ✓ SUPABASE_MAX_FILE_SIZE=5242880 (5MB)


═══════════════════════════════════════════════════════════════════

⏳ APA YANG MASIH PERLU DILAKUKAN DI SUPABASE:
──────────────────────────────────────────────

Buka dashboard: https://app.supabase.com

LANGKAH 1: Buat Bucket
   • Pilih project (nmjloelvqyigmmifdlkc)
   • Menu: Storage → New bucket
   • Nama: mobil-images
   • Pilih PUBLIC (uncheck "Private bucket")
   • Klik Create
   
   ⏱️ Estimasi waktu: 1 menit


LANGKAH 2: Setup Storage Policies
   • Di bucket "mobil-images" → Tab "Policies"
   • Buat policy "Allow public read" (SELECT untuk public)
   • Buat policy "Allow authenticated upload" (INSERT untuk authenticated)
   
   ⏱️ Estimasi waktu: 2 menit


LANGKAH 3: Configure CORS
   • Menu: Settings → API
   • Cari "CORS configuration"
   • Tambahkan domain:
     - https://spk-tukumobil.vercel.app
     - http://localhost:8000 (development)
   • Klik Update
   
   ⏱️ Estimasi waktu: 1 menit


═══════════════════════════════════════════════════════════════════

🧪 TESTING PAGE SUDAH TERSEDIA:
───────────────────────────────

URL: http://localhost:8000/admin/test-supabase
atau
    https://spk-tukumobil.vercel.app/admin/test-supabase

Halaman ini membantu Anda:
✓ Lihat status konfigurasi Supabase
✓ Test upload gambar tanpa perlu membuat mobil
✓ Debug errors jika ada masalah
✓ Lihat log files untuk troubleshooting


═══════════════════════════════════════════════════════════════════

📝 PANDUAN STEP-BY-STEP:
──────────────────────

1. Selesaikan Langkah 1-3 di Supabase Dashboard
   └─→ Total waktu: ~4 menit

2. Jalankan command:
   php artisan config:clear
   └─→ Memastikan Laravel membaca .env terbaru

3. Akses halaman test:
   http://localhost:8000/admin/test-supabase
   └─→ Verifikasi konfigurasi

4. Upload gambar test:
   └─→ Jika berhasil → OK, siap test di mobils
   └─→ Jika gagal → Lihat error message dan perbaiki

5. Jika OK, silakan test di:
   http://localhost:8000/admin/mobils/create
   └─→ Upload gambar mobil
   └─→ Gambar akan tersimpan ke Supabase
   └─→ Database hanya menyimpan URL


═══════════════════════════════════════════════════════════════════

⚠️ COMMON ERRORS & SOLUTIONS:
────────────────────────────

Error: "Supabase credentials belum dikonfigurasi"
→ Solusi: Jalankan php artisan config:clear

Error: "Gagal upload (Status: 401)"
→ Solusi: SUPABASE_KEY salah atau tidak valid

Error: "Gagal upload (Status: 404)"
→ Solusi: Bucket "mobil-images" belum dibuat

Error: "Gagal upload (Status: 403)"
→ Solusi: Storage policies belum dikonfigurasi atau bucket masih Private

Error: CORS Error di browser
→ Solusi: CORS belum dikonfigurasi di Supabase API settings


═══════════════════════════════════════════════════════════════════

🎬 JADI, APA NEXT STEP?
──────────────────────

1. Buka: https://app.supabase.com
2. Login ke project Anda (nmjloelvqyigmmifdlkc)
3. Ikuti Langkah 1-3 di "Apa yang masih perlu dilakukan di Supabase"
4. Setelah selesai, akses: http://localhost:8000/admin/test-supabase
5. Upload test gambar dan verifikasi berhasil
6. Baru test di halaman create/edit mobil

═══════════════════════════════════════════════════════════════════

Perkiraan waktu total untuk siap test: 5-10 menit
Termasuk: Setup Supabase (4 min) + Clear cache (30 sec) + Verification (2 min)

═══════════════════════════════════════════════════════════════════
