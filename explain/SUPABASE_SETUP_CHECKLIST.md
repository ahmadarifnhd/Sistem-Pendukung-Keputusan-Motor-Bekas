⚠️ CHECKLIST SETUP SUPABASE - WAJIB DILAKUKAN SEBELUM TESTING
============================================================

Anda sudah memasukkan credentials ke .env, namun ada beberapa konfigurasi di Supabase yang HARUS dilakukan terlebih dahulu agar sistem bekerja optimal tanpa error!

═══════════════════════════════════════════════════════════════════

📋 LANGKAH 1: Buat Storage Bucket di Supabase
─────────────────────────────────────────────

1. Login ke dashboard Supabase: https://app.supabase.com
2. Pilih project Anda (nmjloelvqyigmmifdlkc)
3. Di sidebar kiri, pilih "Storage"
4. Klik tombol "+ New bucket"
5. Masukkan nama: mobil-images
6. PENTING: UNCHECK "Private bucket" → Pilih PUBLIC
7. Klik "Create bucket"

Status: ⏳ PERLU DILAKUKAN


═══════════════════════════════════════════════════════════════════

📋 LANGKAH 2: Konfigurasi Storage Policies (RLS)
─────────────────────────────────────────────────

1. Di Storage → Pilih bucket "mobil-images"
2. Klik tab "Policies"
3. Klik "New policy" → "For queries in this bucket"
4. Pilih "Create a policy from scratch"
5. Atur permission:
   - Policy name: "Allow public read"
   - Allowed operations: SELECT (check)
   - Target roles: public (check)
   - Using expression: kosongkan (atau true)
   - WITH expression: kosongkan (atau true)
6. Klik "Review" → "Save policy"

7. Buat policy kedua untuk authenticated upload:
   - Klik "New policy" lagi
   - Policy name: "Allow authenticated upload"
   - Allowed operations: INSERT (check)
   - Target roles: authenticated (check)
   - Klik "Save policy"

Status: ⏳ PERLU DILAKUKAN


═══════════════════════════════════════════════════════════════════

📋 LANGKAH 3: Setup CORS (Cross-Origin Resource Sharing)
─────────────────────────────────────────────────────────

1. Buka project settings → API
2. Scroll ke bawah, cari "CORS configuration"
3. Atau buka: https://app.supabase.com/project/[project-id]/settings/api
4. Di "CORS configuration", tambahkan domain Anda:
   - https://spk-tukumobil.vercel.app
   - http://localhost:8000 (untuk development)
5. Klik "Update" atau "Save"

Status: ⏳ PERLU DILAKUKAN


═══════════════════════════════════════════════════════════════════

📋 LANGKAH 4: Verifikasi Environment Variables
──────────────────────────────────────────────

File: .env (sudah Anda isi)

✅ SUPABASE_URL=https://nmjloelvqyigmmifdlkc.supabase.co
✅ SUPABASE_KEY=eyJhbGci... (Anon key Anda)
✅ SUPABASE_BUCKET=mobil-images
✅ SUPABASE_MAX_FILE_SIZE=5242880 (5MB)

Status: ✅ SUDAH BENAR


═══════════════════════════════════════════════════════════════════

📋 LANGKAH 5: Konfigurasi Aplikasi Laravel
────────────────────────────────────────────

Yang sudah dilakukan:

✅ AppServiceProvider.php - Config Supabase sudah terdaftar
✅ SupabaseService.php - Service untuk upload/delete sudah dibuat
✅ MobilController.php - Sudah diupdate untuk gunakan Supabase
✅ Blade Templates - Sudah diupdate untuk URL Supabase

Status: ✅ SUDAH SELESAI


═══════════════════════════════════════════════════════════════════

✨ TESTING - BARU BOLEH DILAKUKAN SETELAH SEMUA CHECKLIST SELESAI!
───────────────────────────────────────────────────────────────────

Setelah menyelesaikan semua langkah di atas, Anda bisa:

1. Akses halaman: http://localhost:8000/admin/mobils/create (atau domain Anda)
2. Isi form dan upload gambar
3. Gambar akan tersimpan ke Supabase
4. Database hanya menyimpan URL Supabase (bukan file lokal)

Anda tidak perlu lagi menyimpan gambar di public/uploads/mobils/


═══════════════════════════════════════════════════════════════════

🔴 KEMUNGKINAN ERROR DAN SOLUSI
────────────────────────────────

ERROR 1: "Supabase credentials belum dikonfigurasi"
→ Pastikan .env sudah diisi dengan benar
→ Jalankan: php artisan config:clear

ERROR 2: "Gagal upload (Status: 401)"
→ Key di .env salah
→ Cek ulang SUPABASE_KEY dari dashboard Supabase

ERROR 3: "Gagal upload (Status: 404)"
→ Bucket "mobil-images" belum dibuat
→ Atau nama bucket salah di .env
→ Pastikan SUPABASE_BUCKET=mobil-images (exact match)

ERROR 4: "Gagal upload (Status: 403)"
→ Bucket policies belum dikonfigurasi
→ Atau bucket masih "Private"
→ Ikuti langkah 1 dan 2 di checklist ini

ERROR 5: CORS Error di browser
→ CORS belum dikonfigurasi
→ Ikuti langkah 3 di checklist ini
→ Tunggu beberapa menit sampai perubahan tersinkronisasi

ERROR 6: "File too large"
→ File melebihi 5MB
→ SUPABASE_MAX_FILE_SIZE dalam .env adalah 5242880 bytes (5MB)


═══════════════════════════════════════════════════════════════════

📊 RINGKASAN STATUS
──────────────────

Backend Code:        ✅ SELESAI
Environment Setup:   ✅ SELESAI  
Supabase Credentials: ✅ DIISI

Persiapan Supabase:  ⏳ PERLU DILAKUKAN (Langkah 1-3 di atas)


═══════════════════════════════════════════════════════════════════

📞 NEXT STEPS
─────────────

1. ✅ Selesaikan Langkah 1-3 di Supabase Dashboard
2. ✅ Clear Laravel config cache: php artisan config:clear
3. ✅ Test upload gambar di halaman edit/create mobil
4. ✅ Verifikasi gambar tersimpan di Supabase Storage
5. ✅ Verifikasi database hanya menyimpan URL (tidak ada file lokal)

Jangan testing sebelum langkah 1-3 di Supabase selesai!

═══════════════════════════════════════════════════════════════════
