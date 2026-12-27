@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">🧪 Supabase Configuration Test</h4>
                </div>
                <div class="card-body">
                    <h5 class="mb-3">Status Konfigurasi</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($config as $key => $value)
                            <tr>
                                <td><strong>{{ $key }}</strong></td>
                                <td>
                                    @if(str_contains($value, '✅'))
                                    <span class="badge bg-success">{{ $value }}</span>
                                    @else
                                    <span class="badge bg-danger">{{ $value }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <hr>

                    <h5 class="mb-3">Test Upload File</h5>
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if (session('message'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <strong>✅ {{ session('message') }}</strong>
                        @if(session('file_url'))
                        <br>
                        <small class="text-muted">URL: {{ session('file_url') }}</small>
                        <br>
                        <img src="{{ session('file_url') }}" style="max-width: 200px; margin-top: 10px; border-radius: 4px;">
                        @endif
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ url('admin/supabase-test-upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">Pilih File untuk di Upload</label>
                            <input type="file" name="file" id="file" class="form-control" accept="image/*" required>
                            <small class="text-muted">Format: JPG, PNG, WebP, GIF. Max size: 5MB</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-cloud-upload-alt"></i> Test Upload
                        </button>
                    </form>

                    <hr>

                    <h5 class="mb-3">Informasi Supabase</h5>
                    <div class="alert alert-info">
                        <small>
                            <strong>URL:</strong> {{ $supabaseUrl }}<br>
                            <strong>Bucket:</strong> {{ config('app.supabase_bucket') }}<br>
                            <strong>Max File Size:</strong> {{ config('app.supabase_max_file_size') / 1024 / 1024 }}MB
                        </small>
                    </div>

                    <div class="alert alert-warning">
                        <strong>⚠️ Important:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Pastikan bucket "motor-images" sudah dibuat di Supabase Dashboard</li>
                            <li>Set bucket akses ke "Public" untuk bisa diakses tanpa auth</li>
                            <li>SUPABASE_KEY harus Anon Key (bukan Service Key)</li>
                            <li>Check CORS settings di Supabase Storage Settings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
</style>
@endsection