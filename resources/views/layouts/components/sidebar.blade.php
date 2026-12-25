@php
    $menu = [
        ['route' => 'dashboard', 'aktif' => 'dashboard', 'ikon' => 'bi-speedometer2', 'nama' => 'Dashboard'],
        ['route' => 'schedule.index', 'aktif' => 'schedule.*', 'ikon' => 'bi-calendar3', 'nama' => 'Jadwal'],
        ['route' => 'bookings.index', 'aktif' => 'bookings.*', 'ikon' => 'bi-calendar-check', 'nama' => 'Booking'],
        ['route' => 'standings.index', 'aktif' => 'standings.*', 'ikon' => 'bi-list-ol', 'nama' => 'Klasemen'],
    ];

    if (auth()->user()->isAdmin()) {
        array_push($menu,
            ['route' => 'payments.index', 'aktif' => 'payments.*', 'ikon' => 'bi-cash-coin', 'nama' => 'Pembayaran'],
            ['route' => 'venues.index', 'aktif' => 'venues.*', 'ikon' => 'bi-geo-alt', 'nama' => 'Venue'],
            ['route' => 'fields.index', 'aktif' => 'fields.*', 'ikon' => 'bi-grid', 'nama' => 'Lapangan'],
            ['route' => 'facilities.index', 'aktif' => 'facilities.*', 'ikon' => 'bi-list-check', 'nama' => 'Fasilitas'],
            ['route' => 'teams.index', 'aktif' => 'teams.*', 'ikon' => 'bi-shield', 'nama' => 'Tim'],
            ['route' => 'players.index', 'aktif' => 'players.*', 'ikon' => 'bi-people', 'nama' => 'Pemain'],
            ['route' => 'tournaments.index', 'aktif' => 'tournaments.*', 'ikon' => 'bi-trophy', 'nama' => 'Turnamen'],
            ['route' => 'users.index', 'aktif' => 'users.*', 'ikon' => 'bi-person-gear', 'nama' => 'Pengguna'],
            ['route' => 'reports.index', 'aktif' => 'reports.*', 'ikon' => 'bi-file-earmark-pdf', 'nama' => 'Laporan'],
        );
    } else {
        $menu[] = ['route' => 'my-teams.index', 'aktif' => 'my-teams.*', 'ikon' => 'bi-shield', 'nama' => 'Tim Saya'];
    }
@endphp
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text fw-light">Minisoccer</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column">
                @foreach ($menu as $item)
                    <li class="nav-item">
                        <a href="{{ route($item['route']) }}" @class(['nav-link', 'active' => request()->routeIs($item['aktif'])])>
                            <i class="nav-icon bi {{ $item['ikon'] }}" aria-hidden="true"></i>
                            <p>{{ $item['nama'] }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
