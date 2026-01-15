# Setup Supabase untuk Penyimpanan Gambar

Panduan lengkap untuk mengintegrasikan Supabase Storage ke project Tuku Mobil.

## 📋 Persyaratan
- Account Supabase (gratis di https://supabase.com)
- Akses ke file `.env` project

## 🚀 Langkah-langkah Setup

### 1. Buat Project di Supabase

1. Kunjungi https://supabase.com dan login/daftar
2. Klik "New Project"
3. Isi nama project, region, dan password database
4. Tunggu project dibuat (±30 detik)

### 2. Dapatkan API Credentials

1. Di dashboard Supabase, buka menu "Settings" → "API"
2. Copy nilai berikut:
   - **Project URL** (gunakan sebagai `SUPABASE_URL`)
   - **Anon Key** (gunakan sebagai `SUPABASE_KEY`)

Contoh:
```
SUPABASE_URL = https://your-project.supabase.co
SUPABASE_KEY = eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

### 3. Buat Storage Bucket

1. Di sidebar, pilih "Storage"
2. Klik "Create a new bucket"
3. Nama bucket: **mobil-images** (atau sesuai preferensi)
4. Pilih akses: **Public** (agar gambar bisa diakses publik)
5. Klik "Create bucket"

### 4. Update File .env

Edit file `.env` di root project dan tambahkan/update:

```env
# Supabase Configuration
SUPABASE_URL=https://your-project.supabase.co
SUPABASE_KEY=your-anon-key-here
SUPABASE_BUCKET=mobil-images
SUPABASE_MAX_FILE_SIZE=5242880
```

**Ganti nilai berikut dengan data Anda:**
- `your-project` → nama project Supabase Anda
- `your-anon-key-here` → Anon Key dari Settings → API
- `mobil-images` → nama bucket jika berbeda
- `5242880` → ukuran max file dalam bytes (5MB)

### 5. Testing Koneksi

Run command di terminal:

```bash
php artisan tinker
```

Di Tinker shell, jalankan:

```php
$supabase = new App\Services\SupabaseService();
echo $supabase->supabaseUrl;
```

Jika menampilkan URL Supabase Anda, koneksi berhasil! ✅

## 🔐 Keamanan (Penting untuk Production!)

### 1. Update CORS Policy

1. Buka Supabase Dashboard → Storage → Settings
2. Di bagian "CORS", tambahkan origin project Anda:
```
https://spk-tukumobil.vercel.app
http://localhost:8000
```

### 3. Update RLS Policy (Row Level Security)

1. Buka SQL Editor di Supabase
2. Jalankan query untuk membuat public read policy:

```sql
CREATE POLICY "Public read access" ON storage.objects
  FOR SELECT USING (bucket_id = 'mobil-images');

CREATE POLICY "Authenticated uploads" ON storage.objects
  FOR INSERT WITH CHECK (bucket_id = 'mobil-images');
```

## 🎯 Fitur Integrasi

### Upload Gambar
- Automatic validation (tipe file & ukuran)
- Error handling yang informatif
- Support untuk JPG, PNG, WebP, GIF

### Update Gambar
- Otomatis hapus gambar lama saat update
- Ganti dengan gambar baru

### Delete Gambar
- Otomatis hapus dari Supabase saat record dihapus

## 🐛 Troubleshooting

### "Gagal upload ke Supabase: 401 Unauthorized"
**Solusi:** 
- Cek `SUPABASE_KEY` di `.env` (harus Anon Key, bukan Service Key)
- Pastikan KEY tidak memiliki spasi

### "Gagal upload ke Supabase: 404 Not Found"
**Solusi:**
- Cek `SUPABASE_URL` dan `SUPABASE_BUCKET` di `.env`
- Pastikan bucket sudah dibuat dan public

### "Ukuran file terlalu besar"
**Solusi:**
- Naikkan `SUPABASE_MAX_FILE_SIZE` di `.env` (dalam bytes)
- Default: 5242880 (5MB)
- Max recommended: 52428800 (50MB)

### Gambar tidak tampil di frontend
**Solusi:**
- Cek CORS setting di Supabase Storage
- Pastikan gambar accessible (bucket public)
- Cek URL di database (seharusnya URL lengkap Supabase)

## 📊 Monitoring

### Cek Upload Count
Buka Supabase Dashboard → Storage → mobil-images

### Cek Storage Usage
Settings → Storage Usage

### Check Logs
Buka Settings → Logs jika ada error

## 🔄 Migrasi Data Lama

Jika punya gambar lama di local storage, untuk memindahkan ke Supabase:

```bash
php artisan tinker

$supabase = new App\Services\SupabaseService();
$mobils = \App\Models\Mobil::whereNotNull('gambar')->get();

foreach ($mobils as $mobil) {
    if (file_exists(public_path($mobil->gambar))) {
        $result = $supabase->uploadFile(
            new \Illuminate\Http\UploadedFile(
                public_path($mobil->gambar),
                basename($mobil->gambar)
            ),
            'mobils'
        );
        
        if ($result['success']) {
            $mobil->update(['gambar' => $result['url']]);
        }
    }
}
```

## 📚 Resource Tambahan

- [Dokumentasi Supabase Storage](https://supabase.com/docs/guides/storage)
- [Pricing Supabase](https://supabase.com/pricing)
- [Free Tier Limits](https://supabase.com/docs/guides/platform/org-based-billing#free-tier)

---

**Free Tier Supabase includes:**
- 100 MB storage
- 2 GB bandwidth
- Unlimited API calls

Cukup untuk development & testing! 🎉
