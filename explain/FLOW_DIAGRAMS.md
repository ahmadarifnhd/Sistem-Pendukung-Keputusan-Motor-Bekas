# 🔄 FLOW DIAGRAM - Upload Gambar ke Supabase

## OLD SYSTEM (Local Storage)
```
┌─────────────────────────────────────────────────────────────┐
│                     USER UPLOAD GAMBAR                       │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│              MobilController@store()                         │
│  1. Validate file                                            │
│  2. Generate filename                                        │
│  3. Move to /public/uploads/mobils/                          │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│     SERVER DISK (/public/uploads/mobils/)                   │
│     [File 1] [File 2] [File 3] ... [File N]                 │
│     Problem: Disk space penuh, tidak scalable!              │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│         DATABASE (mobils table)                              │
│  Field gambar: "uploads/mobils/123456.jpg"                  │
│  (Path local, hanya bisa akses dari server)                 │
└─────────────────────────────────────────────────────────────┘
```

## NEW SYSTEM (Supabase)
```
┌─────────────────────────────────────────────────────────────┐
│                     USER UPLOAD GAMBAR                       │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│           MobilController@store()                            │
│  1. Validate file                                            │
│  2. Call SupabaseService->uploadFile()                      │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│          SupabaseService (app/Services/)                     │
│  1. Validate (type, size)                                    │
│  2. Read file content                                        │
│  3. POST to Supabase API                                     │
│  4. Get public URL back                                      │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│        SUPABASE STORAGE (Cloud)                              │
│     Bucket: mobil-images                                     │
│     Files stored globally with CDN                           │
│     URL: https://project.supabase.co/storage/v1/...         │
│     ✨ Automatic scaling, secure, fast                       │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│         DATABASE (mobils table)                              │
│  Field gambar: "https://project.supabase.co/storage..."     │
│  (URL publik, bisa diakses dari mana saja)                  │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│              VIEWS (Display Gambar)                          │
│  <img src="{{ $mobil->gambar }}">                            │
│  Gambar langsung dari Supabase CDN                           │
│  ⚡ Fast loading, automatic caching                          │
└─────────────────────────────────────────────────────────────┘
```

---

## EDIT DATA FLOW
```
┌──────────────────────────────────────────────────────────┐
│        USER KLIK EDIT & UPLOAD GAMBAR BARU              │
└──────────────────┬───────────────────────────────────────┘
                   │
                   ▼
┌──────────────────────────────────────────────────────────┐
│     MobilController@update()                             │
│     Call SupabaseService->replaceFile()                  │
└──────────────────┬───────────────────────────────────────┘
                   │
        ┌──────────┴──────────┐
        │                     │
        ▼                     ▼
   ┌────────────┐        ┌────────────┐
   │ DELETE OLD │        │ UPLOAD NEW │
   │  GAMBAR    │        │  GAMBAR    │
   └────────────┘        └────────────┘
        │                     │
        └──────────┬──────────┘
                   │
                   ▼
┌──────────────────────────────────────────────────────────┐
│      DATABASE UPDATE                                      │
│      gambar = "new-url-from-supabase"                    │
└──────────────────────────────────────────────────────────┘
```

---

## DELETE DATA FLOW
```
┌──────────────────────────────────────────────────────────┐
│        USER KLIK DELETE MOBIL                            │
└──────────────────┬───────────────────────────────────────┘
                   │
                   ▼
┌──────────────────────────────────────────────────────────┐
│     MobilController@destroy()                            │
│     Call SupabaseService->deleteFile()                   │
└──────────────────┬───────────────────────────────────────┘
                   │
        ┌──────────┴──────────┐
        │                     │
        ▼                     ▼
   ┌────────────┐        ┌────────────┐
   │ DELETE dari│        │ DELETE dari │
   │ SUPABASE   │        │ DATABASE   │
   └────────────┘        └────────────┘
        │                     │
        └──────────┬──────────┘
                   │
                   ▼
┌──────────────────────────────────────────────────────────┐
│      ✅ SELESAI - TIDAK ADA ORPHAN FILES                │
└──────────────────────────────────────────────────────────┘
```

---

## ARCHITECTURE DIAGRAM
```
┌─────────────────────────────────────────────────────────────┐
│                     LARAVEL APPLICATION                      │
│                                                               │
│  ┌───────────────────────────────────────────────────────┐  │
│  │            Routes & Controllers                       │  │
│  │  - MobilController (CRUD)                             │  │
│  │  - SupabaseTestController (testing)                   │  │
│  └───────────────────────┬─────────────────────────────┘  │
│                          │                                  │
│  ┌───────────────────────▼─────────────────────────────┐  │
│  │         SupabaseService (app/Services/)             │  │
│  │                                                       │  │
│  │  uploadFile() ──────────────────────┐                │  │
│  │  deleteFile() ──────────────────────┤                │  │
│  │  replaceFile() ─────────────────────┤                │  │
│  │  validateFileUrl() ──────────────────┤                │  │
│  │                                      │                │  │
│  └──────────────────────────────────────┤────────────────┘  │
│                                         │                    │
│  ┌────────────────────────────────────────┼────────────────┐  │
│  │              Database                  │                │  │
│  │  mobils table                          │                │  │
│  │  (stores URL from Supabase)            │                │  │
│  └────────────────────────────────────────┼────────────────┘  │
│                                           │                   │
└───────────────────────────────────────────┼───────────────────┘
                                            │
                    ┌───────────────────────▼──────────────────┐
                    │                                          │
                    ▼                                          ▼
        ┌──────────────────────┐              ┌──────────────────────┐
        │   SUPABASE API       │              │  SUPABASE STORAGE    │
        │  https://...         │              │  mobil-images bucket │
        │  /storage/v1/object  │◄────────────►│  CDN Global          │
        └──────────────────────┘              └──────────────────────┘
```

---

## API CALL SEQUENCE (Upload)
```
1. User Select File
   └─► Input type="file" name="gambar"

2. Form Submit
   └─► POST /mobils (MobilController@store)

3. Validate File
   └─► MobilStoreRequest validation

4. Call SupabaseService
   └─► $supabaseService->uploadFile($file, 'mobils')

5. Service Validate
   └─► Check type, size, MIME type

6. HTTP POST to Supabase
   └─► POST https://project.supabase.co/storage/v1/object/...
   └─► Headers: Authorization, Content-Type
   └─► Body: File binary content

7. Supabase Response
   └─► 200 OK with public URL

8. Get Public URL
   └─► $result['url'] = "https://..."

9. Save to Database
   └─► Mobil::create(['gambar' => $url])

10. Redirect Success
    └─► return redirect()->route('mobils.index')

11. Display in View
    └─► <img src="{{ $mobil->gambar }}">
    └─► Load directly from Supabase CDN
```

---

## ERROR HANDLING FLOW
```
Upload Attempt
      │
      ├─► Invalid File?
      │   └─► Return error: "File harus berupa gambar"
      │
      ├─► File Too Large?
      │   └─► Return error: "Ukuran file terlalu besar"
      │
      ├─► Upload Failed (401)?
      │   └─► Return error: "Unauthorized - Check API Key"
      │
      ├─► Upload Failed (404)?
      │   └─► Return error: "Bucket not found"
      │
      └─► Success!
          └─► Save URL to DB
              └─► Redirect success
```

---

## FOLDER STRUCTURE
```
tukumobil/
├── app/
│   ├── Services/
│   │   └── SupabaseService.php ✨ NEW
│   ├── Http/
│   │   └── Controllers/Admin/
│   │       ├── MobilController.php ✏️ UPDATED
│   │       └── SupabaseTestController.php ✨ NEW
│   └── Providers/
│       └── AppServiceProvider.php ✏️ UPDATED
│
├── config/
│   └── supabase.php ✨ NEW
│
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── mobils/
│       │   │   ├── index.blade.php ✏️ UPDATED
│       │   │   ├── create.blade.php ✏️ UPDATED
│       │   │   └── edit.blade.php ✏️ UPDATED
│       │   └── supabase-test.blade.php ✨ NEW
│
├── .env ✏️ UPDATED (Supabase credentials)
│
└── Documentation/
    ├── README_SUPABASE.md ✨ NEW
    ├── QUICK_START.md ✨ NEW
    ├── IMPLEMENTATION_GUIDE.md ✨ NEW
    ├── SUPABASE_SETUP.md ✨ NEW
    ├── SUPABASE_CHECKLIST.md ✨ NEW
    └── SUPABASE_IMPLEMENTATION_COMPLETE.md ✨ NEW
```

---

## STATE DIAGRAM (Gambar Lifecycle)
```
┌─────────────┐
│  Not Exists │
└──────┬──────┘
       │
       │ User Upload
       ▼
┌─────────────┐       User Edit       ┌──────────────┐
│   Uploaded  │──────────────────────►│  Uploading   │
│  (In Supabase)◄────────────────────│  Replacement │
└──────┬──────┘                       └──────────────┘
       │                                      │
       │ User Delete                          │ Success
       │                                      │
       ▼                                      ▼
┌─────────────────────────────────────────────────────┐
│           Deleted from Supabase                     │
│     (Record also deleted from Database)             │
└─────────────────────────────────────────────────────┘
```

---

## COMPARISON: Before vs After
```
BEFORE (Local Storage)          AFTER (Supabase)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Storage      Server Disk            Cloud (Supabase)
Reliability  Moderate               High (SLA 99.99%)
Scalability  Limited                Unlimited
Speed        Slow (single server)   Fast (global CDN)
Backup       Manual                 Automatic
Security     Exposed in server      Secure & encrypted
Cost         Cheap (initially)      Free tier 100MB
Maintenance  Required               Automatic
Growth       Difficult              Easy
Disasters    Data loss risk         Protected
Bandwidth    Counted as server      Separate quota
```

---

**Diagram created**: 2026-01-16  
**Status**: ✅ All flows implemented
