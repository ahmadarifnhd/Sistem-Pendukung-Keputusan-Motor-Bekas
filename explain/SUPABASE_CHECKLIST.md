# ✅ CHECKLIST IMPLEMENTASI SUPABASE

Gunakan checklist ini untuk memastikan setup Supabase berjalan dengan optimal.

## 📋 PRE-SETUP (Sebelum Testing)

- [ ] Akun Supabase sudah dibuat (https://supabase.com)
- [ ] Project Supabase sudah dibuat
- [ ] Mendapat Project URL dari Supabase Dashboard
- [ ] Mendapat Anon Key dari Supabase Dashboard → Settings → API
- [ ] Bucket "mobil-images" sudah dibuat dengan akses "Public"

## 🔧 KONFIGURASI (.env)

- [ ] Buka file `.env` di root project
- [ ] Tambahkan/update 4 variabel Supabase:
  - [ ] `SUPABASE_URL=https://your-project.supabase.co`
  - [ ] `SUPABASE_KEY=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...` (Anon Key)
  - [ ] `SUPABASE_BUCKET=mobil-images`
  - [ ] `SUPABASE_MAX_FILE_SIZE=5242880` (5MB)
- [ ] Pastikan TIDAK ada spasi di awal/akhir value
- [ ] Simpan file `.env`

## 🚀 VERIFY INSTALLATION

File-file yang sudah dibuat otomatis:

### ✅ Service Layer
- [x] `app/Services/SupabaseService.php` - Core service untuk Supabase

### ✅ Config
- [x] `config/supabase.php` - Config template
- [x] `app/Providers/AppServiceProvider.php` - Updated untuk load config

### ✅ Controllers
- [x] `app/Http/Controllers/Admin/MobilController.php` - Updated dengan Supabase
- [x] `app/Http/Controllers/Admin/SupabaseTestController.php` - Testing endpoint

### ✅ Views
- [x] `resources/views/admin/mobils/index.blade.php` - Updated
- [x] `resources/views/admin/mobils/create.blade.php` - Updated
- [x] `resources/views/admin/mobils/edit.blade.php` - Updated
- [x] `resources/views/admin/supabase-test.blade.php` - Testing page

### ✅ Documentation
- [x] `SUPABASE_SETUP.md` - Setup guide lengkap
- [x] `IMPLEMENTATION_GUIDE.md` - Panduan implementasi
- [x] `SUPABASE_CHECKLIST.md` - File ini

## 🧪 TESTING SETUP

### Step 1: Clear Cache (PENTING!)
```bash
php artisan config:cache
php artisan cache:clear
```

### Step 2: Test Konfigurasi
Buka di browser (sesuaikan dengan URL project Anda):
```
http://localhost:8000/admin/supabase-test
atau
https://your-domain.com/admin/supabase-test
```

### Step 3: Verifikasi Status

Di halaman test, seharusnya muncul:
- [x] ✅ SUPABASE_URL - Configured
- [x] ✅ SUPABASE_KEY - Configured
- [x] ✅ SUPABASE_BUCKET - mobil-images
- [x] ✅ SUPABASE_MAX_FILE_SIZE - 5.0MB

Jika ada yang ❌, cek kembali file `.env`

### Step 4: Upload Test File

1. Di halaman `/admin/supabase-test`, upload gambar test
2. Jika upload berhasil:
   - Muncul pesan "Upload berhasil!"
   - Tampil preview gambar dari Supabase
   - URL ditampilkan (format: `https://your-project.supabase.co/storage/v1/object/public/mobil-images/...`)
3. Jika gagal, lihat error message dan troubleshoot sesuai SUPABASE_SETUP.md

## ✨ PRODUCTION USAGE

Setelah testing berhasil:

### Tambah Data Mobil
- [x] Buka Admin → Daftar Mobil
- [x] Klik "Tambah Data"
- [x] Isi semua field
- [x] Upload gambar (akan otomatis ke Supabase)
- [x] Klik "Tambahkan"
- [x] Cek di Supabase Dashboard → Storage → mobil-images (file ada?)

### Edit Data Mobil
- [x] Klik "Edit" pada mobil yang ingin diubah
- [x] Update informasi
- [x] Jika update gambar:
  - [x] Upload gambar baru
  - [x] Gambar lama otomatis terhapus dari Supabase
- [x] Klik "Update Data"

### Delete Data Mobil
- [x] Klik "Delete" pada mobil
- [x] Konfirmasi penghapusan
- [x] Cek Supabase Storage (gambar sudah dihapus?)

## 🔒 SECURITY (Optional untuk Production)

Untuk production dengan authentication:

- [ ] Update CORS di Supabase Storage Settings
  - [ ] Tambah domain Anda: `https://spk-tukumobil.vercel.app`
  - [ ] Tambah localhost untuk testing: `http://localhost:8000`

- [ ] Implementasi RLS Policies (opsional)
  - [ ] Jalankan SQL di Supabase SQL Editor untuk restrict akses

- [ ] Gunakan Service Key untuk admin (bukan Anon Key)
  - [ ] Create separate endpoint dengan auth check
  - [ ] Store Service Key di environment yang aman

## 📊 MONITORING

Setelah live:

- [ ] Monitor storage di Supabase Dashboard → Storage
- [ ] Cek file count dan total size
- [ ] Monitor bandwidth usage (free tier: 2GB/month)
- [ ] Cek logs di Settings → Logs jika ada error

## 🔄 ROLLBACK (Jika ada issue)

Jika ingin kembali ke local storage:

1. Undo changes di MobilController (git checkout atau restore old code)
2. Update database field untuk path local (atau migrasi ulang)
3. Pastikan `public/uploads/mobils/` folder ada
4. Upload ulang gambar dari Supabase ke local (manual)

## 💾 DATABASE NOTES

**Field yang menyimpan gambar**: `mobils.gambar`

Sekarang field ini menyimpan:
- **Sebelum**: `uploads/mobils/1234567890_uniqid.jpg` (path lokal)
- **Sekarang**: `https://your-project.supabase.co/storage/v1/object/public/mobil-images/mobils/1234567890_uniqid.jpg` (URL lengkap)

Tidak perlu migration database, field string bisa menampung URL lengkap.

## 🆘 TROUBLESHOOTING QUICK LINKS

- Unauthorized 401? → Cek SUPABASE_KEY di `.env`
- 404 Not Found? → Cek SUPABASE_URL dan SUPABASE_BUCKET
- CORS Error? → Update CORS settings di Supabase Storage Settings
- Gambar tidak muncul? → Pastikan bucket access = "Public"
- Upload slow? → Normal, Supabase CDN cache butuh waktu

Lihat **SUPABASE_SETUP.md** untuk troubleshooting detail.

## 📞 NEED HELP?

1. Cek SUPABASE_SETUP.md - Comprehensive guide
2. Cek IMPLEMENTATION_GUIDE.md - How-to guide
3. Buka test page: `/admin/supabase-test` - Check status
4. Lihat Supabase Dashboard Logs untuk error details
5. Check browser console (F12) untuk network errors

## ✅ FINAL CHECKLIST

Sebelum declare setup "done":

- [ ] Upload test file berhasil di `/admin/supabase-test`
- [ ] Gambar muncul di preview setelah upload
- [ ] Bisa tambah mobil dengan gambar
- [ ] Bisa edit mobil dengan gambar baru
- [ ] Bisa delete mobil (gambar ikut terhapus)
- [ ] Gambar muncul di daftar mobil (index page)
- [ ] Storage di Supabase menunjukkan file ada
- [ ] Tidak ada error di browser console
- [ ] Tidak ada error di Laravel logs

---

## 📈 NEXT STEPS (Optional)

1. **Optimize Images**: Compress images sebelum upload
2. **Add Watermark**: Tambah watermark otomatis di gambar
3. **CDN Cache**: Setup more aggressive caching di Supabase
4. **Backup**: Export gambar secara berkala
5. **Migration Tool**: Buat script otomatis migrate gambar lama

---

**Status**: ✅ Ready to Use
**Last Updated**: 2026-01-16
**Maintained by**: Your Name
