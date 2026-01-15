# 🎯 QUICK START - Supabase Integration

## ⚡ 5 Menit Setup

```bash
# 1. Edit .env dan tambahkan ini:
SUPABASE_URL=https://your-project.supabase.co
SUPABASE_KEY=your-anon-key
SUPABASE_BUCKET=mobil-images
SUPABASE_MAX_FILE_SIZE=5242880

# 2. Clear cache
php artisan config:cache

# 3. Test di browser
http://localhost:8000/admin/supabase-test

# 4. Upload test file - jika berhasil, setup OK!
```

## 🔑 Dapat Credentials Dari Mana?

1. Login ke https://supabase.com
2. Buka project Anda
3. Settings → API
4. Copy: **Project URL** dan **Anon key**

## 🗂️ Create Bucket

1. Di Supabase Dashboard, klik **Storage**
2. Create new bucket
3. Name: `mobil-images`
4. Privacy: **Public**

## ✨ That's it!

Sistem sekarang:
- Upload gambar → Supabase
- Simpan URL → Database
- Delete record → Auto delete gambar dari Supabase

## 📚 Full Docs

- `IMPLEMENTATION_GUIDE.md` - Lengkap step-by-step
- `SUPABASE_SETUP.md` - Troubleshooting & security
- `SUPABASE_CHECKLIST.md` - Verification checklist

## ❓ Troubleshoot

| Error | Solution |
|-------|----------|
| 401 Unauthorized | Check SUPABASE_KEY is Anon Key (not Service Key) |
| 404 Not Found | Check SUPABASE_URL and SUPABASE_BUCKET name |
| CORS Error | Add domain to Supabase Storage → CORS settings |
| File too large | Increase SUPABASE_MAX_FILE_SIZE in .env |

---

**Status**: ✅ Ready to Deploy
