<div class="mb-3">
    <label for="venue_id" class="form-label">Venue</label>
    <select id="venue_id" name="venue_id" class="form-select @error('venue_id') is-invalid @enderror">
        <option value="">Pilih venue</option>
        @foreach ($semua_venue as $venue)
            <option value="{{ $venue->id }}" @selected(old('venue_id', $field->venue_id ?? null) == $venue->id)>{{ $venue->name }}</option>
        @endforeach
    </select>
    @error('venue_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $field->name ?? null) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="type" class="form-label">Jenis</label>
    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
        <option value="">Pilih jenis</option>
        @foreach (\App\Models\Field::TYPE as $kode => $label)
            <option value="{{ $kode }}" @selected(old('type', $field->type ?? null) == $kode)>{{ $label }}</option>
        @endforeach
    </select>
    @error('type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="price_per_hour" class="form-label">Harga per jam (Rp)</label>
    <input type="number" min="1000" step="1000" id="price_per_hour" name="price_per_hour" class="form-control @error('price_per_hour') is-invalid @enderror"
        value="{{ old('price_per_hour', isset($field) ? (int) $field->price_per_hour : null) }}">
    @error('price_per_hour')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <span class="form-label d-block">Fasilitas</span>
    @php($dipilih = old('facilities', old('_token') ? [] : (isset($field) ? $field->facilities->modelKeys() : [])))
    @foreach ($semua_fasilitas as $facility)
        <div class="form-check form-check-inline">
            <input type="checkbox" class="form-check-input" id="facility-{{ $facility->id }}" name="facilities[]"
                value="{{ $facility->id }}" @checked(in_array($facility->id, (array) $dipilih))>
            <label class="form-check-label" for="facility-{{ $facility->id }}">{{ $facility->name }}</label>
        </div>
    @endforeach
    @if ($errors->has('facilities') || $errors->has('facilities.*'))
        <div class="invalid-feedback d-block">Fasilitas tidak valid.</div>
    @endif
</div>
<div class="mb-3">
    <span class="form-label d-block">Status</span>
    @foreach ([1 => 'Aktif', 0 => 'Nonaktif'] as $nilai => $label)
        <div class="form-check form-check-inline">
            <input type="radio" class="form-check-input" id="is_active-{{ $nilai }}" name="is_active" value="{{ $nilai }}"
                @checked((int) old('is_active', $field->is_active ?? 1) === $nilai)>
            <label class="form-check-label" for="is_active-{{ $nilai }}">{{ $label }}</label>
        </div>
    @endforeach
    @error('is_active')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
