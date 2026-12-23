@extends('layouts.app')

@section('judul', 'Jadwal Lapangan')

@section('content')
    @php($filter = $venue_id ? ['venue_id' => $venue_id] : [])
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('schedule.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto">
                <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}"
                    class="form-control form-control-sm w-auto" aria-label="Tanggal">
                <select name="venue_id" class="form-select form-select-sm w-auto" aria-label="Venue">
                    <option value="">Semua venue</option>
                    @foreach ($semua_venue as $venue)
                        <option value="{{ $venue->id }}" @selected($venue_id === $venue->id)>{{ $venue->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Tampilkan</button>
            </form>
            <div class="btn-group">
                <a href="{{ route('schedule.index', ['tanggal' => $tanggal->copy()->subDay()->format('Y-m-d'), ...$filter]) }}"
                    class="btn btn-sm btn-outline-secondary" aria-label="Hari sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
                <a href="{{ route('schedule.index', $filter) }}" class="btn btn-sm btn-outline-secondary">Hari ini</a>
                <a href="{{ route('schedule.index', ['tanggal' => $tanggal->copy()->addDay()->format('Y-m-d'), ...$filter]) }}"
                    class="btn btn-sm btn-outline-secondary" aria-label="Hari berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="card-body">
            <h2 class="fs-5">{{ $tanggal->translatedFormat('l, d F Y') }}</h2>
            <p class="text-secondary">Klik Pesan pada jam yang kosong. Lama bermain bisa diubah di formulir booking.</p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-start position-sticky start-0 z-1">Lapangan</th>
                            @foreach ($semua_jam as $jam)
                                <th scope="col">{{ sprintf('%02d:00', $jam) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($semua_lapangan as $field)
                            <tr>
                                <th scope="row" class="text-start position-sticky start-0 z-1" style="min-width: 9rem">
                                    {{ $field->name }}
                                    <div class="small fw-normal text-secondary">{{ $field->venue->name }}</div>
                                    <div class="small fw-normal text-secondary">Rp{{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</div>
                                </th>
                                @foreach ($jadwal[$field->id] as $slot)
                                    @if ($slot['booking'] && auth()->user()->isAdmin())
                                        <td class="table-secondary">
                                            <a href="{{ route('bookings.edit', $slot['booking']) }}" class="small text-reset"
                                                title="{{ $slot['booking']->user->name }}, {{ substr($slot['booking']->start_time, 0, 5) }} - {{ substr($slot['booking']->end_time, 0, 5) }}">Terisi</a>
                                        </td>
                                    @elseif ($slot['booking'])
                                        <td class="table-secondary small">{{ $slot['booking']->user_id === auth()->id() ? 'Milik Anda' : 'Terisi' }}</td>
                                    @elseif ($slot['lewat'])
                                        <td class="small text-secondary">Lewat</td>
                                    @else
                                        <td>
                                            <a href="{{ route('bookings.create', ['field_id' => $field->id, 'booking_date' => $tanggal->format('Y-m-d'), 'start_time' => $slot['mulai'], 'end_time' => $slot['selesai']]) }}"
                                                class="btn btn-sm btn-outline-success"
                                                aria-label="Pesan {{ $field->name }} jam {{ $slot['mulai'] }}">Pesan</a>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($semua_jam) + 1 }}" class="text-secondary">Belum ada lapangan aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
