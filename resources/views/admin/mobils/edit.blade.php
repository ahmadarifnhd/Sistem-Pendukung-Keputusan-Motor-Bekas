@extends('layouts.admin')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary">
        <h5 class="m-0 font-weight-bold text-white">Form Edit Data Mobil</h5>
    </div>
    <div class="card-body" style="max-height: none; overflow: visible;">
        <form action="{{ route('mobils.update', $mobil->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
            @csrf
            @method('put')
            
            <!-- SECTION 1: INFORMASI DASAR -->
            <h4 class="mb-3 mt-3">Informasi Dasar</h4>
            <hr>
            
            <div class="form-group">
                <label for="nopol">Nopol</label>
                <input type="text" name="nopol" class="form-control" placeholder="Masukan nomor polisi"
                    value="{{ old('nopol', $mobil->nopol) }}" />
            </div>
            <div class="form-group">
                <label for="nama">Nama Mobil</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukan nama mobil"
                    value="{{ old('nama', $mobil->nama) }}" />
            </div>
            <div class="form-group">
                <label for="slug">Slug (URL)</label>
                <input type="text" name="slug" class="form-control" placeholder="Masukan slug mobil"
                    value="{{ old('slug', $mobil->slug) }}" />
            </div>
            
            <!-- SECTION 2: GAMBAR -->
            <h4 class="mb-3 mt-4">Gambar Mobil</h4>
            <hr>
            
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
            
            <!-- SECTION 3: SPESIFIKASI MOBIL (KRITERIA) -->
            @if($kriteria && $kriteria->count() > 0)
                <h4 class="mb-3 mt-4">Spesifikasi Mobil (Kriteria)</h4>
                <hr>
                
                <div class="row">
                    @foreach($kriteria as $k)
                        @php
                            $fieldName = strtolower($k->kode);
                            $fieldLabel = $k->nama;
                            $fieldValue = old($fieldName, $mobil->{$fieldName} ?? '');
                            
                            // Check if subKriterias exist
                            $firstSubKriteria = $k->subKriterias->first();
                            $isTextAttribute = $k->subKriterias->isEmpty() ? false : 
                                (!$firstSubKriteria || 
                                !preg_match('/^[\d\s\.\<\>\=\-]+/', $firstSubKriteria->sub_kriteria ?? ''));
                        @endphp
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="{{ $fieldName }}">{{ $fieldLabel }} ({{ $k->kode }})</label>
                                
                                @if(!$isTextAttribute && $k->subKriterias->isNotEmpty())
                                    <input type="number" name="{{ $fieldName }}" class="form-control" placeholder="Masukan {{ $fieldLabel }}" value="{{ $fieldValue }}" step="0.01" />
                                    <small class="text-muted d-block mt-1">Atribut: {{ $k->atribut }} | Bobot: {{ $k->bobot }}</small>
                                @elseif($isTextAttribute && $k->subKriterias->isNotEmpty())
                                    <select name="{{ $fieldName }}" class="form-control" id="{{ $fieldName }}">
                                        <option value="">-- Pilih {{ $fieldLabel }} --</option>
                                        @foreach($k->subKriterias as $sub)
                                            <option value="{{ $sub->sub_kriteria }}" @selected($fieldValue === $sub->sub_kriteria)>
                                                {{ $sub->sub_kriteria }} (Skor: {{ $sub->skor_sub_kriteria }})
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="{{ $fieldName }}" class="form-control" placeholder="Masukan {{ $fieldLabel }}" value="{{ $fieldValue }}" />
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <!-- SECTION 4: INFORMASI TAMBAHAN -->
            <h4 class="mb-3 mt-4">Informasi Tambahan</h4>
            <hr>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="seri">Seri</label>
                        <input type="text" name="seri" id="seri" class="form-control" placeholder="Contoh: V6, Type X" value="{{ old('seri', $mobil->seri ?? '-') }}" />
                        <small class="text-muted">Opsional: Tipe/varian mobil</small>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="pemilik">Pemilik</label>
                        <input type="text" name="pemilik" id="pemilik" class="form-control" placeholder="Nama pemilik" value="{{ old('pemilik', $mobil->pemilik ?? '') }}" />
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="ketersediaan">Ketersediaan</label>
                        <select class="form-control" name="ketersediaan" id="ketersediaan">
                            <option value="Tersedia" {{ (strtolower(old('ketersediaan', $mobil->ketersediaan ?? '')) === 'tersedia') ? 'selected' : '' }}>Tersedia</option>
                            <option value="Tidak Tersedia" {{ (strtolower(old('ketersediaan', $mobil->ketersediaan ?? '')) === 'tidak tersedia') ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="alamat_pemilik">Alamat Pemilik</label>
                        <textarea class="form-control" name="alamat_pemilik" id="alamat_pemilik" placeholder="Masukan alamat pemilik" rows="2">{{ old('alamat_pemilik', $mobil->alamat_pemilik ?? '') }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" placeholder="Masukan deskripsi mobil" rows="3">{{ old('deskripsi', $mobil->deskripsi ?? '') }}</textarea>
                    </div>
                </div>
            </div>
            
            <!-- BUTTONS -->
            <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-fw fa-pen mr-2"></i>Update Data</button>
                <a href="{{ route('mobils.index') }}" class="btn btn-secondary ml-2"><i class="fas fa-fw fa-arrow-left mr-2"></i>Kembali</a>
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