<div class="mb-3">
    <label for="name" class="form-label">Nama turnamen</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $tournament->name ?? null) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="start_date" class="form-label">Tanggal mulai</label>
    <input type="date" id="start_date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
        value="{{ old('start_date', isset($tournament) ? $tournament->start_date->format('Y-m-d') : null) }}">
    @error('start_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="end_date" class="form-label">Tanggal selesai</label>
    <input type="date" id="end_date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
        value="{{ old('end_date', isset($tournament) ? $tournament->end_date->format('Y-m-d') : null) }}">
    @error('end_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="registration_fee" class="form-label">Biaya pendaftaran (Rp)</label>
    <input type="number" min="0" step="1000" id="registration_fee" name="registration_fee" class="form-control @error('registration_fee') is-invalid @enderror"
        value="{{ old('registration_fee', $tournament->registration_fee ?? 0) }}">
    @error('registration_fee')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach (\App\Models\Tournament::STATUS as $kode => $label)
            <option value="{{ $kode }}" @selected(old('status', $tournament->status ?? 'open') == $kode)>{{ $label }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
