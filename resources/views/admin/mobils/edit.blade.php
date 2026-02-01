@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        Form Edit Data
    </div>
    <div class="card-body">
        <form action="{{ route('mobils.update', $mobil->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="form-group">
                <label for="nopol">Nopol</label>
                <input type="text" name="nopol" class="form-control" placeholder="Masukan nomor polisi"
                    value="{{ old('nopol', $mobil->nopol) }}" />
            </div>
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukan Mobil "
                    value="{{ old('nama', $mobil->nama) }}" />
            </div>
            <div class="form-group">
                <label for="slug">Nama Slug (URL)</label>
                <input type="text" name="slug" class="form-control" placeholder="Masukan slug mobil"
                    value="{{ old('slug', $mobil->slug) }}" />
            </div>
            <div class="form-group">
                <label for="gambar">Gambar</label>
                @php
                // Gunakan placeholder jika tidak ada gambar
                $placeholder = asset('backend/img/mobil-placeholder.svg');
                $currentImg = !empty($mobil->gambar) ? $mobil->gambar : $placeholder;
                @endphp
                <div style="margin-bottom: 10px;">
                    <img id="gambar-current" src="{{ $currentImg }}" width="150" style="border: 2px solid #ccc; padding: 5px; border-radius: 4px;" alt="{{ $mobil->nama }}">
                </div>
                <input type="file" name="gambar" id="gambar-input" class="form-control" accept="image/*" />
                <small class="text-muted d-block mt-2">Format: PNG atau JPG. Ukuran max: 5 MB</small>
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
                    $fieldValue = old($fieldName, $mobil->{$fieldName} ?? '');
                    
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
            <div class="form-group">
                <label for="pemilik">Pemilik</label>
                <textarea class="form-control" name="pemilik" placeholder="Masukan nama pemilik" id="pemilik">{{ old('pemilik', $mobil->pemilik) }}</textarea>
            </div>
            <div class="form-group">
                <label for="alamat_pemilik">Alamat Pemilik</label>
                <textarea class="form-control" name="alamat_pemilik" placeholder="Masukan alamat pemilik" id="alamat_pemilik">{{ old('alamat_pemilik', $mobil->alamat_pemilik) }}</textarea>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" placeholder="Masukan Deskripsi" id="deskripsi">{{ old('deskripsi', $mobil->deskripsi) }}</textarea>
            </div>
            <div class="form-group">
                <label for="ketersediaan">Ketersediaan</label>
                <select class="form-control" name="ketersediaan" id="ketersediaan">
                    <option {{$mobil->ketersediaan == 'tersedia' ? 'selected' : null}} value="tersedia">Tersedia</option>
                    <option {{$mobil->ketersediaan == 'tidak tersedia' ? 'selected' : null}} value="tidak tersedia">Tidak Tersedia</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-pen mr-2"></i>Update Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Preview gambar sebelum upload
    document.querySelector('input[name="gambar"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.querySelector('#gambar-current');

        if (file) {
            // Validasi ukuran file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 5MB');
                this.value = '';
                return;
            }

            // Validasi tipe file
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar (JPG, PNG, dll)');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(event) {
                preview.src = event.target.result;
                preview.style.border = '2px solid #4CAF50';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection