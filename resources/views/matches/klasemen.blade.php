{{-- Tabel klasemen. Dipanggil dengan: $klasemen. --}}
<div class="card mb-4">
    <div class="card-header">
        <h2 class="card-title">Klasemen</h2>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th class="text-start">Tim</th>
                    <th><abbr title="Main">M</abbr></th>
                    <th><abbr title="Menang">Mn</abbr></th>
                    <th><abbr title="Seri">S</abbr></th>
                    <th><abbr title="Kalah">K</abbr></th>
                    <th>Gol</th>
                    <th><abbr title="Selisih gol">SG</abbr></th>
                    <th>Poin</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($klasemen as $baris)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start">{{ $baris['tim']->name }}</td>
                        <td>{{ $baris['main'] }}</td>
                        <td>{{ $baris['menang'] }}</td>
                        <td>{{ $baris['seri'] }}</td>
                        <td>{{ $baris['kalah'] }}</td>
                        <td class="text-nowrap">{{ $baris['gol'] }} - {{ $baris['kebobolan'] }}</td>
                        <td>{{ $baris['selisih'] > 0 ? '+' : '' }}{{ $baris['selisih'] }}</td>
                        <td class="fw-bold">{{ $baris['poin'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="small text-secondary mb-0">Menang 3 poin, seri 1 poin. Jika poin sama, urutan ditentukan oleh selisih gol, lalu jumlah gol.</p>
    </div>
</div>
