@extends('layouts.admin')
@section('content')

@if(count($errors)>0)
@foreach($errors->all() as $error)
<div class="alert alert-danger" role="alert">
    {{ $error }}
</div>
@endforeach
@endif

@if(Session::has('success'))
<div class="alert alert-success" role="alert">
    {{ Session('success') }}
</div>

@endif
<div class="col-lg-12 order-lg-1">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tambah Kriteria</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('kriteria.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Kode</label>
                    <input type="text" class="form-control" name="kode" required>
                </div>
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Bobot</label>
                    <input type="text" class="form-control" name="bobot" required>
                </div>
                <div class="form-group">
                    <label>Atribut</label>
                    <input type="text" class="form-control" name="atribut" required>
                </div>

                <!-- Sub Kriteria Section -->
                <div class="card mt-3 mb-3">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Sub Kriteria</h6>
                    </div>
                    <div class="card-body">
                        <div id="sub-kriterias-container">
                            <div class="sub-kriteria-row mb-3 p-3 border rounded">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Sub Kriteria</label>
                                        <input type="text" class="form-control" name="sub_kriteria[]" placeholder="Contoh: < 120 Juta">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Skor Sub Kriteria</label>
                                        <input type="text" class="form-control" name="skor_sub_kriteria[]" placeholder="Contoh: 5">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-danger remove-sub-kriteria" style="display:none;">Hapus</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-success" id="add-sub-kriteria">+ Tambah Sub Kriteria</button>
                    </div>
                </div>

                <div class="form-group">
                    <button class="btn btn-primary btn-block">Simpan Kriteria</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-sub-kriteria').addEventListener('click', function() {
        const container = document.getElementById('sub-kriterias-container');
        const newRow = document.querySelector('.sub-kriteria-row').cloneNode(true);

        // Clear input values
        newRow.querySelectorAll('input').forEach(input => input.value = '');

        // Show remove button
        newRow.querySelector('.remove-sub-kriteria').style.display = 'block';

        // Add remove event listener
        newRow.querySelector('.remove-sub-kriteria').addEventListener('click', function() {
            newRow.remove();
            updateRemoveButtons();
        });

        container.appendChild(newRow);
        updateRemoveButtons();
    });

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.sub-kriteria-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-sub-kriteria');
            if (rows.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }

    updateRemoveButtons();
</script>

@endsection