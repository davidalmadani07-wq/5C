@if (auth()->user()->isAdmin())
    <div class="mb-3">
        <label for="user_id" class="form-label">Pemesan</label>
        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">Pilih pemesan</option>
            @foreach ($semua_user as $user)
                <option value="{{ $user->id }}" @selected(old('user_id', $booking->user_id ?? null) == $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif
<div class="mb-3">
    <label for="field_id" class="form-label">Lapangan</label>
    <select id="field_id" name="field_id" class="form-select @error('field_id') is-invalid @enderror">
        <option value="">Pilih lapangan</option>
        @foreach ($semua_lapangan as $field)
            <option value="{{ $field->id }}" @selected(old('field_id', $booking->field_id ?? $awal['field_id'] ?? null) == $field->id)>
                {{ $field->name }} - {{ $field->venue->name }} (Rp{{ number_format($field->price_per_hour, 0, ',', '.') }}/jam)
            </option>
        @endforeach
    </select>
    @error('field_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="booking_date" class="form-label">Tanggal</label>
    <input type="date" id="booking_date" name="booking_date" class="form-control @error('booking_date') is-invalid @enderror"
        value="{{ old('booking_date', isset($booking) ? $booking->booking_date->format('Y-m-d') : ($awal['booking_date'] ?? null)) }}">
    @error('booking_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="start_time" class="form-label">Jam mulai</label>
    <input type="time" id="start_time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
        value="{{ old('start_time', isset($booking) ? substr($booking->start_time, 0, 5) : ($awal['start_time'] ?? null)) }}">
    @error('start_time')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="end_time" class="form-label">Jam selesai</label>
    <input type="time" id="end_time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
        value="{{ old('end_time', isset($booking) ? substr($booking->end_time, 0, 5) : ($awal['end_time'] ?? null)) }}">
    @error('end_time')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
@if (auth()->user()->isAdmin())
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Booking::STATUS as $kode => $label)
                <option value="{{ $kode }}" @selected(old('status', $booking->status ?? 'pending') == $kode)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif
<p class="text-secondary mb-0">Total harga dihitung otomatis dari harga lapangan dan lama bermain.</p>
