@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="m-0">🧪 Test Supabase Configuration</h3>
                </div>
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                    @endif

                    <h5>📋 Configuration Status</h5>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <td><strong>Supabase URL</strong></td>
                            <td>
                                @if ($config['supabase_url'])
                                <span class="badge badge-success">✓ Configured</span><br>
                                <code style="font-size: 11px;">{{ substr($config['supabase_url'], 0, 50) }}...</code>
                                @else
                                <span class="badge badge-danger">✗ Missing</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Supabase Key</strong></td>
                            <td>
                                @if ($config['supabase_key'])
                                <span class="badge badge-success">✓ Configured</span><br>
                                <code style="font-size: 11px;">{{ substr($config['supabase_key'], 0, 50) }}...</code>
                                @else
                                <span class="badge badge-danger">✗ Missing</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Bucket Name</strong></td>
                            <td>
                                @if ($config['supabase_bucket'])
                                <span class="badge badge-success">✓ Configured</span><br>
                                <strong>{{ $config['supabase_bucket'] }}</strong>
                                @else
                                <span class="badge badge-danger">✗ Missing</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Max File Size</strong></td>
                            <td>
                                {{ round($config['supabase_max_file_size'] / 1024 / 1024) }} MB
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Overall Status</strong></td>
                            <td>
                                @if ($isConfigured)
                                <span class="badge badge-success" style="font-size: 14px;">✓ READY FOR TESTING</span>
                                @else
                                <span class="badge badge-danger" style="font-size: 14px;">✗ INCOMPLETE CONFIGURATION</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    @if ($isConfigured)
                    <hr>
                    <h5>📤 Test File Upload</h5>
                    <form action="{{ route('admin.test-supabase.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="test_image">Pilih Gambar untuk Di-Test</label>
                            <input type="file" name="test_image" id="test_image" class="form-control" accept="image/*" required>
                            <small class="text-muted">Max: {{ round($config['supabase_max_file_size'] / 1024 / 1024) }}MB. Tipe: JPG, PNG, WebP, GIF</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload mr-2"></i>Test Upload
                        </button>
                    </form>

                    <hr>
                    <h5>📋 Troubleshooting</h5>
                    <p><strong>Pastikan Anda sudah:</strong></p>
                    <ul>
                        <li>✓ Membuat bucket "{{ $config['supabase_bucket'] }}" di Supabase Storage</li>
                        <li>✓ Mengubah bucket menjadi PUBLIC (bukan Private)</li>
                        <li>✓ Menambahkan storage policies untuk public read dan authenticated upload</li>
                        <li>✓ Mengkonfigurasi CORS di Supabase API settings</li>
                        <li>✓ Menjalankan <code>php artisan config:clear</code></li>
                    </ul>

                    <p class="mt-3">
                        <a href="{{ route('admin.test-supabase.logs') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-file-alt mr-1"></i>View Logs
                        </a>
                    </p>
                    @else
                    <div class="alert alert-warning mt-3">
                        <strong>⚠️ Configuration Incomplete!</strong><br>
                        Pastikan semua Supabase credentials sudah diisi di file .env:
                        <ul class="mt-2 mb-0">
                            <li>SUPABASE_URL</li>
                            <li>SUPABASE_KEY</li>
                            <li>SUPABASE_BUCKET</li>
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="m-0">ℹ️ Info</h5>
                </div>
                <div class="card-body">
                    <p><strong>Tujuan Page Ini:</strong></p>
                    <p>Untuk men-test konfigurasi Supabase tanpa perlu membuat data mobil terlebih dahulu.</p>

                    <hr>
                    <p><strong>Apa Yang Akan Terjadi:</strong></p>
                    <ol style="font-size: 13px;">
                        <li>Upload gambar ke folder "test" di Supabase Storage</li>
                        <li>Jika berhasil → Gambar tersimpan di Supabase</li>
                        <li>Jika gagal → Lihat error message untuk debug</li>
                    </ol>

                    <hr>
                    <p><strong>Environment:</strong></p>
                    <ul style="font-size: 13px;">
                        <li>APP_ENV: <code>{{ $config['app_env'] }}</code></li>
                        <li>APP_DEBUG: <code>{{ $config['app_debug'] }}</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection