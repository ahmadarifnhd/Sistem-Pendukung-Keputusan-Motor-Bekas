@if(!empty($sawResult) && count($sawResult) > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Nilai Normalisasi SAW</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga (C1)</th>
                        <th>Kilometer (C2)</th>
                        <th>Tahun (C3)</th>
                        <th>Mesin (C4)</th>
                        <th>Penumpang (C5)</th>
                        <th>Bahan Bakar (C6)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sawResult as $result)
                    <tr>
                        <td><strong>{{ $result['nama'] ?? '-' }}</strong></td>
                        <td>{{ number_format($result['normalized']['C1'] ?? 0, 4) }}</td>
                        <td>{{ number_format($result['normalized']['C2'] ?? 0, 4) }}</td>
                        <td>{{ number_format($result['normalized']['C3'] ?? 0, 4) }}</td>
                        <td>{{ number_format($result['normalized']['C4'] ?? 0, 4) }}</td>
                        <td>{{ number_format($result['normalized']['C5'] ?? 0, 4) }}</td>
                        <td>{{ number_format($result['normalized']['C6'] ?? 0, 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif