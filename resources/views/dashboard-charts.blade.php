<style>
    .grafik { --seri: #257de0; --garis: #e1e0d9; }
    [data-bs-theme="dark"] .grafik { --seri: #338ced; --garis: #3a4047; }
    .grafik-plot { position: relative; height: 180px; margin: 1.5rem 0 0 4rem; border-bottom: 1px solid var(--garis); }
    .grafik-garis { position: absolute; left: 0; right: 0; border-top: 1px solid var(--garis); }
    .grafik-garis span { position: absolute; right: 100%; top: -.7em; padding-right: .5rem; white-space: nowrap; }
    .grafik-kolom { position: absolute; inset: 0; display: flex; }
    .grafik-kolom > div { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; }
    .grafik-kolom span { white-space: nowrap; }
    .grafik-kolom i { width: 24px; background: var(--seri); border-radius: 4px 4px 0 0; }
    .grafik-label { display: flex; margin-left: 4rem; }
    .grafik-label span { flex: 1; text-align: center; }
    .grafik-baris { display: flex; align-items: center; gap: .5rem; }
    .grafik-baris i { height: 16px; min-width: 2px; background: var(--seri); border-radius: 0 4px 4px 0; }
</style>
@php($rupiah = fn (int|float $nilai) => 'Rp'.number_format($nilai, 0, ',', '.'))
@php($ringkas = fn (int|float $nilai) => $nilai >= 1000000 ? 'Rp'.str_replace('.', ',', (string) round($nilai / 1000000, 2)).' jt' : ($nilai >= 1000 ? 'Rp'.str_replace('.', ',', (string) round($nilai / 1000, 1)).' rb' : 'Rp'.$nilai))
<div class="row grafik">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="card-title">Nilai Booking per Bulan</h2>
            </div>
            <div class="card-body small">
                <p class="text-secondary mb-0">Menurut tanggal main, tidak termasuk yang dibatalkan.</p>
                <div class="grafik-plot">
                    @foreach ([1, 0.5] as $bagian)
                        <div class="grafik-garis" style="bottom: {{ $bagian * 100 }}%"><span class="text-secondary">{{ $ringkas($skala * $bagian) }}</span></div>
                    @endforeach
                    <div class="grafik-kolom">
                        @foreach ($per_bulan as $bulan)
                            <div tabindex="0" data-bs-toggle="tooltip" data-bs-title="{{ $bulan['nama'] }}: {{ $rupiah($bulan['total']) }}, {{ $bulan['jumlah'] }} booking">
                                @if ($bulan['total'] > 0 && $bulan['total'] === $per_bulan->max('total'))
                                    <span>{{ $ringkas($bulan['total']) }}</span>
                                @endif
                                <i style="height: {{ round($bulan['total'] / $skala * 100, 2) }}%"></i>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="grafik-label text-secondary" aria-hidden="true">
                    @foreach ($per_bulan as $bulan)
                        <span>{{ $bulan['singkat'] }}</span>
                    @endforeach
                </div>
                <details class="mt-3">
                    <summary>Lihat tabel</summary>
                    <table class="table table-sm mt-2 mb-0">
                        <thead><tr><th>Bulan</th><th class="text-end">Booking</th><th class="text-end">Nilai</th></tr></thead>
                        <tbody>
                            @foreach ($per_bulan as $bulan)
                                <tr><td>{{ $bulan['nama'] }}</td><td class="text-end">{{ $bulan['jumlah'] }}</td><td class="text-end">{{ $rupiah($bulan['total']) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </details>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="card-title">Lapangan Paling Sering Dipesan</h2>
            </div>
            <div class="card-body small">
                <p class="text-secondary">Jumlah booking pada {{ $per_bulan->first()['nama'] }} sampai {{ $per_bulan->last()['nama'] }}.</p>
                @forelse ($lapangan_teratas as $field)
                    <div class="mb-3" tabindex="0" data-bs-toggle="tooltip" data-bs-title="{{ $field->name }}, {{ $field->venue->name }}: {{ $field->jumlah }} booking">
                        <div>{{ $field->name }} <span class="text-secondary">{{ $field->venue->name }}</span></div>
                        <div class="grafik-baris">
                            <i style="width: {{ round($field->jumlah / $lapangan_teratas->max('jumlah') * 85, 2) }}%"></i>
                            <span>{{ $field->jumlah }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada booking pada periode ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.grafik [data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
    });
</script>
