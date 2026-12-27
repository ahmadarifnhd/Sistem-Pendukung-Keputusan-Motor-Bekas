# 🚀 Panduan Implementasi Supabase untuk Tuku Motor

## Ringkasan Perubahan
Sistem penyimpanan gambar telah diubah dari **Local Storage** ke **Supabase Storage**. Hanya URL gambar yang disimpan di database.

---

## ✅ File-File yang Telah Dibuat/Diubah

### Service Layer
- **`app/Services/SupabaseService.php`** - Service untuk handle upload/delete ke Supabase

### Config
- **`config/supabase.php`** - Konfigurasi Supabase
- **`.env`** - Environment variables untuk Supabase

### Controllers
- **`app/Http/Controllers/Admin/MotorController.php`** - Updated untuk menggunakan Supabase
- **`app/Http/Controllers/Admin/SupabaseTestController.php`** - Testing controller

### Views
- **`resources/views/admin/motors/index.blade.php`** - Updated untuk menampilkan URL dari Supabase
- **`resources/views/admin/motors/create.blade.php`** - Updated
- **`resources/views/admin/motors/edit.blade.php`** - Updated
- **`resources/views/admin/supabase-test.blade.php`** - Testing page

### Documentation
- **`SUPABASE_SETUP.md`** - Dokumentasi setup lengkap

---

## 🔧 Setup Awal (HARUS DILAKUKAN)

### Step 1: Buat Akun Supabase
1. Kunjungi https://supabase.com
2. Click "Start your project"
3. Daftar dengan email atau GitHub
4. Verifikasi email

### Step 2: Buat Project Baru
1. Klik "New Project"
2. Isi form:
   - **Name**: tuku-motor (atau nama lain)
   - **Region**: Pilih yang terdekat (Asia)
   - **Password**: Buat password yang kuat
3. Klik "Create new project"
4. Tunggu ~1 menit untuk project dibuat

### Step 3: Dapatkan Credentials
1. Di Dashboard Supabase, buka **Settings** → **API**
2. Copy nilai berikut (bagian "Project Settings"):
   - **Project URL** → gunakan untuk `SUPABASE_URL`
   - **Anon key** → gunakan untuk `SUPABASE_KEY`

Contoh:
```
URL: https://abcdefgh.supabase.co
Key: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

### Step 4: Setup Storage Bucket
1. Di sidebar Supabase, klik **Storage**
2. Klik **Create a new bucket**
3. Isi:
   - **Name**: `motor-images`
   - **Privacy**: Select **Public**
4. Klik **Create bucket**

### Step 5: Update File .env
Edit file `.env` di root project:

```env
# Supabase Configuration
SUPABASE_URL=https://your-project-id.supabase.co
SUPABASE_KEY=your-anon-key-here
SUPABASE_BUCKET=motor-images
SUPABASE_MAX_FILE_SIZE=5242880
```

### Step 6: Clear Cache
Jalankan di terminal:

```bash
php artisan config:cache
```

---

## 🧪 Testing Setup

Setelah configure `.env`, test koneksi Anda:

1. **Buka URL Testing** (jika sudah setup routes):
   ```
   http://localhost:8000/admin/supabase-test
   atau
   https://your-domain.com/admin/supabase-test
   ```

2. **Lihat Status Konfigurasi** - semua harus ✅ (hijau)

3. **Test Upload**:
   - Pilih gambar dari komputer
   - Klik "Test Upload"
   - Jika berhasil, akan menampilkan preview gambar dari Supabase

---

## 📝 Cara Menggunakan

### Tambah Data Motor Baru
1. Login ke admin panel
2. Klik **Daftar Motor** → **Tambah Data**
3. Isi form seperti biasa
4. Upload gambar (otomatis ke Supabase)
5. Klik **Tambahkan**

→ Gambar akan tersimpan di Supabase, URL disimpan di database

### Edit Data Motor
1. Klik tombol **Edit** pada motor yang ingin diubah
2. Bisa mengubah gambar atau tidak
3. Jika upload gambar baru:
   - Gambar lama otomatis terhapus dari Supabase
   - Gambar baru disimpan
4. Klik **Update Data**

### Hapus Data Motor
1. Klik tombol **Delete** pada motor yang ingin dihapus
2. Konfirmasi penghapusan
3. Gambar otomatis terhapus dari Supabase, data terhapus dari database

---

## 🔐 Security Notes

### CORS Settings (Penting!)
Jika frontend di domain berbeda dari backend, update CORS:

1. Di Supabase Dashboard → **Storage** → **Settings**
2. Tambahkan domain Anda di CORS Origins:
   ```
   https://spk-tukumobil.vercel.app
   http://localhost:8000
   http://localhost:3000
   ```

### RLS Policy (Row Level Security)
Opsional, untuk production lebih aman. Jalankan di SQL Editor Supabase:

```sql
-- Allow public to read files in motor-images bucket
CREATE POLICY "Public read access" ON storage.objects
  FOR SELECT USING (bucket_id = 'motor-images');

-- Allow only authenticated users to insert
CREATE POLICY "Authenticated uploads" ON storage.objects
  FOR INSERT WITH CHECK (bucket_id = 'motor-images');
```

---

## ⚙️ Code Structure

### SupabaseService.php
Method-method yang tersedia:

```php
// Upload file
$result = $supabase->uploadFile($file, 'motors');
// Return: ['success' => bool, 'url' => string, 'error' => string]

// Delete file
$success = $supabase->deleteFile($fileUrl);
// Return: bool

// Replace file (delete old, upload new)
$result = $supabase->replaceFile($newFile, $oldUrl, 'motors');
// Return: ['success' => bool, 'url' => string, 'error' => string]
```

### MotorController.php
- **store()** - Upload gambar baru ke Supabase
- **update()** - Replace gambar (hapus lama, upload baru)
- **destroy()** - Hapus gambar dari Supabase saat delete record

---

## 🐛 Troubleshooting

### Error: "401 Unauthorized"
**Penyebab**: API key salah atau expired
**Solusi**:
- Cek `.env`, pastikan `SUPABASE_KEY` sama dengan Anon Key di Supabase Dashboard
- Jangan gunakan Service Key, hanya Anon Key
- Cek tidak ada spasi di awal/akhir key

### Error: "404 Not Found"
**Penyebab**: URL atau bucket name salah
**Solusi**:
- Cek `SUPABASE_URL` di `.env` (format: `https://xxxxx.supabase.co`)
- Cek `SUPABASE_BUCKET` harus `motor-images` (atau sesuai nama bucket Anda)
- Pastikan bucket sudah dibuat di Supabase Dashboard

### Error: "Bucket not found"
**Penyebab**: Bucket belum dibuat atau nama salah
**Solusi**:
- Buka Supabase Dashboard → Storage
- Pastikan bucket `motor-images` ada
- Jika tidak ada, buat bucket baru dengan nama `motor-images`

### Gambar tidak muncul di preview
**Penyebab**: URL tidak accessible atau CORS issue
**Solusi**:
- Pastikan bucket access setting adalah **Public**
- Cek CORS settings di Supabase Storage Settings
- Test direct URL di browser (paste URL gambar di address bar)

### "Ukuran file terlalu besar"
**Penyebab**: File melebihi max size
**Solusi**:
- Default max size: 5MB
- Untuk naikkan, update `SUPABASE_MAX_FILE_SIZE` di `.env` (dalam bytes)
- Contoh untuk 10MB: `SUPABASE_MAX_FILE_SIZE=10485760`

---

## 📊 Monitoring

### Cek Upload Count & Storage Usage
1. Buka Supabase Dashboard
2. Klik **Storage** → **motor-images**
3. Lihat jumlah file dan total storage

### Cek Activity Log
1. Settings → **Logs**
2. Filter by bucket atau timestamp

---

## 🔄 Migrasi Gambar Lama (Optional)

Jika ada gambar yang masih di local storage, jalankan:

```bash
php artisan tinker

# Jalankan perintah ini di tinker
$supabase = new App\Services\SupabaseService();
$motors = \App\Models\Motor::whereNotNull('gambar')->get();

foreach ($motors as $motor) {
    $localPath = public_path($motor->gambar);
    if (file_exists($localPath)) {
        // Buat UploadedFile instance
        $file = new \Illuminate\Http\UploadedFile(
            $localPath,
            basename($motor->gambar),
            mime_content_type($localPath)
        );
        
        $result = $supabase->uploadFile($file, 'motors');
        
        if ($result['success']) {
            $motor->update(['gambar' => $result['url']]);
            echo "✅ Migrated: {$motor->nama}\n";
        }
    }
}

exit
```

---

## 💡 Tips

1. **Development**: Gunakan free tier Supabase (100MB storage cukup)
2. **Production**: Monitor storage usage, upgrade jika perlu
3. **Backup**: Supabase otomatis backup setiap hari
4. **Speed**: Gambar disimpan di CDN Supabase, loading cepat
5. **Security**: Tidak perlu expose server untuk file uploads

---

## 📚 Resources

- Docs: https://supabase.com/docs/guides/storage
- Pricing: https://supabase.com/pricing
- Dashboard: https://app.supabase.com
- Free Tier: 100MB storage, 2GB bandwidth/month

---

## ✨ Summary

**Sebelum**: Local file → Server → Database
**Sekarang**: File → Supabase Storage → Database hanya URL

✅ Lebih aman (files tidak di server lokal)
✅ Lebih cepat (CDN global)
✅ Lebih fleksibel (skala unlimited)
✅ Lebih mudah (automatic management)

---

**Butuh bantuan?** Cek SUPABASE_SETUP.md untuk detail lebih lanjut!
