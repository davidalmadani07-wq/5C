<style>
    .data {
        width: 100%;
        border-collapse: collapse;
        font-size: 9pt;
    }

    .data th {
        background-color: #1f6f43;
        color: #ffffff;
        padding: 2mm;
        border: 0.2mm solid #1f6f43;
    }

    .data td {
        padding: 2mm;
        border: 0.2mm solid #999999;
    }
</style>

<page backtop="26mm" backbottom="14mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.6mm solid #000000;">
            <tr>
                <td style="width: 100%; padding-bottom: 2mm;">
                    <span style="font-size: 16pt; font-weight: bold;">MINISOCCER</span><br>
                    Sistem Pemesanan Lapangan
                </td>
            </tr>
        </table>
    </page_header>

    <page_footer>
        <table style="width: 100%; font-size: 9pt; color: #666666;">
            <tr>
                <td style="width: 50%;">Dicetak: {{ now()->translatedFormat('d M Y') }}</td>
                <td style="width: 50%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 style="text-align: center;">LAPORAN BOOKING</h3>
    <p>Periode: {{ $dari->translatedFormat('d M Y') }} sampai {{ $sampai->translatedFormat('d M Y') }}</p>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 14%;">Jam</th>
                <th style="width: 24%;">Lapangan</th>
                <th style="width: 17%;">Pemesan</th>
                <th style="width: 14%;">Status</th>
                <th style="width: 11%;">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($semua_booking as $booking)
                <tr>
                    <td style="width: 6%;">{{ $loop->iteration }}</td>
                    <td style="width: 14%;">{{ $booking->booking_date->translatedFormat('d M Y') }}</td>
                    <td style="width: 14%;">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                    <td style="width: 24%;">{{ $booking->field->name }}, {{ $booking->field->venue->name }}</td>
                    <td style="width: 17%;">{{ $booking->user->name }}</td>
                    <td style="width: 14%;">{{ \App\Models\Booking::STATUS[$booking->status] ?? $booking->status }}</td>
                    <td style="width: 11%; text-align: right;">{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="width: 100%; text-align: center;">Tidak ada booking pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah: {{ $semua_booking->count() }} booking<br>
        <b>Total tanpa yang dibatalkan: Rp{{ number_format($total, 0, ',', '.') }}</b></p>

    <table style="width: 100%;">
        <tr>
            <td style="width: 60%;"></td>
            <td style="width: 40%;">
                Banjarbaru, {{ now()->translatedFormat('d F Y') }}<br>
                Admin,<br><br><br><br>
                <b>{{ auth()->user()->name }}</b>
            </td>
        </tr>
    </table>
</page>
