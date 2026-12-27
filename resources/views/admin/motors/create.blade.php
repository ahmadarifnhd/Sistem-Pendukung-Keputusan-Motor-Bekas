@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        Form Tambah Data
    </div>
    <div class="card-body">
        <form action="{{ route('motors.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="nopol">Nopol</label>
                <input type="text" name="nopol" class="form-control" placeholder="Masukan nomor polisi"
                    value="{{ old('nopol') }}" />
            </div>
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukan Motor "
                    value="{{ old('nama') }}" />
            </div>
            <div class="form-group">
                <label for="slug">Nama Slug (URL) </label>
                <input type="text" name="slug" class="form-control" placeholder="Masukan slug motor"
                    value="{{ old('slug') }}" />
            </div>
            <div class="form-group">
                <label for="gambar">Gambar</label>
                <div id="gambar-preview-container" style="margin-bottom: 10px;">
                    <img id="gambar-preview" src="" style="max-width: 200px; display: none; border: 2px solid #ccc; padding: 5px; border-radius: 4px;" alt="Preview" />
                </div>
                <input type="file" name="gambar" class="form-control" accept="image/*" />
                <small class="text-muted">Format: PNG atau JPG. Ukuran max: 5 MB</small>
            </div>


            @php
            // Render kriteria fields dinamis menggunakan kolom C1-C20
            // Field name adalah lowercase dari kode: C1 → c1, C2 → c2, dst
            @endphp

            <!-- Render kriteria fields dinamis dari database -->
            @foreach($kriteria as $k)
                @php
                    // Field name dari kode: C1 → c1, C2 → c2, dst
                    $fieldName = strtolower($k->kode);
                    $fieldLabel = $k->nama;
                    $fieldValue = old($fieldName);
                    
                    // Determine input type based on sub_kriterias content
                    // If all sub_kriteria are numeric patterns, use number input
                    // Otherwise use dropdown/text input
                    $isTextAttribute = $k->subKriterias->isEmpty() ? false : 
                        !$k->subKriterias->first() || 
                        !preg_match('/^[\d\s\.\<\>\=\-]+/', $k->subKriterias->first()->sub_kriteria);
                @endphp
                
                <div class="form-group">
                    <label for="{{ $fieldName }}">{{ $fieldLabel }} ({{ $k->kode }})</label>
                    
                    @if(!$isTextAttribute && $k->subKriterias->isNotEmpty())
                        <!-- Numeric attribute: use number input -->
                        <input type="number" 
                            name="{{ $fieldName }}" 
                            class="form-control" 
                            placeholder="Masukan {{ $fieldLabel }} (angka)"
                            value="{{ $fieldValue }}"
                            step="0.01" />
                        <small class="text-muted d-block mt-1">Atribut: {{ $k->atribut }} | Bobot: {{ $k->bobot }}</small>
                    @elseif($isTextAttribute && $k->subKriterias->isNotEmpty())
                        <!-- Text attribute: use dropdown from sub_kriterias -->
                        <select name="{{ $fieldName }}" class="form-control" id="{{ $fieldName }}">
                            <option value="">-- Pilih {{ $fieldLabel }} --</option>
                            @foreach($k->subKriterias as $sub)
                                <option value="{{ $sub->sub_kriteria }}" 
                                    @selected($fieldValue === $sub->sub_kriteria)>
                                    {{ $sub->sub_kriteria }} (Skor: {{ $sub->skor_sub_kriteria }})
                                </option>
                            @endforeach
                        </select>
                    @else
                        <!-- Fallback: text input -->
                        <input type="text" 
                            name="{{ $fieldName }}" 
                            class="form-control" 
                            placeholder="Masukan {{ $fieldLabel }}"
                            value="{{ $fieldValue }}" />
                    @endif
                </div>
            @endforeach

            <!-- Non-kriteria fields (tetap hardcoded) -->
            <hr class="my-4">
            <h5 class="mb-3">Informasi Pemilik dan Deskripsi</h5>
            
            <div class="form-group">
                <label for="seri">Seri</label>
                <input type="text" name="seri" class="form-control" placeholder="Masukan seri motor" value="{{ old('seri') }}" />
            </div>
            
            <div class="form-group">
                <label for="pemilik">Pemilik</label>
                <textarea class="form-control" name="pemilik" placeholder="Masukan nama pemilik" id="pemilik" rows="3">{{ old('pemilik') }}</textarea>
            </div>
            
            <div class="form-group">
                <label for="alamat_pemilik">Alamat Pemilik</label>
                <textarea class="form-control" name="alamat_pemilik" placeholder="Masukan alamat pemilik" id="alamat_pemilik" rows="3">{{ old('alamat_pemilik') }}</textarea>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" placeholder="Masukan Deskripsi" id="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
            </div>
            
            <div class="form-group">
                <label for="ketersediaan">Ketersediaan</label>
                <select class="form-control" name="ketersediaan" id="ketersediaan">
                    <option value="tidak tersedia">Tidak Tersedia</option>
                    <option value="tersedia">Tersedia</option>
                </select>
            </div>
            
            <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-fw fa-plus-circle mr-2"></i>Tambahkan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Auto-generate slug from nama
    document.querySelector('input[name="nama"]').addEventListener('keyup', function() {
        const nama = this.value;
        const slug = nama.toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^\w-]/g, '')
            .replace(/-+/g, '-')
            .trim('-');
        document.querySelector('input[name="slug"]').value = slug;
    });

    // Preview gambar sebelum upload
    document.querySelector('input[name="gambar"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.querySelector('#gambar-preview');

        if (file) {
            // Validasi ukuran file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 5MB');
                this.value = '';
                preview.style.display = 'none';
                return;
            }

            // Validasi tipe file
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar (JPG, PNG, dll)');
                this.value = '';
                preview.style.display = 'none';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(event) {
                preview.src = event.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
@endsection