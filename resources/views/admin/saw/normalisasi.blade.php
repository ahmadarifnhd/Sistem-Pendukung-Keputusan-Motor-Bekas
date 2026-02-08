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
                        @foreach($kriteriaList as $k)
                        <th>{{ $k['nama'] }} ({{ $k['kode'] }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sawResult as $result)
                    <tr>
                        <td><strong>{{ $result['nama'] ?? '-' }}</strong></td>
                        @foreach($kriteriaList as $k)
                        <td>{{ number_format($result['normalized'][$k['kode']] ?? 0, 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif