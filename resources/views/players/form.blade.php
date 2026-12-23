<div class="mb-3">
    <label for="team_id" class="form-label">Tim</label>
    <select id="team_id" name="team_id" class="form-select @error('team_id') is-invalid @enderror">
        <option value="">Pilih tim</option>
        @foreach ($semua_tim as $team)
            <option value="{{ $team->id }}" @selected(old('team_id', $player->team_id ?? null) == $team->id)>{{ $team->name }}</option>
        @endforeach
    </select>
    @error('team_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $player->name ?? null) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="jersey_number" class="form-label">Nomor punggung</label>
    <input type="number" min="1" max="99" id="jersey_number" name="jersey_number" class="form-control @error('jersey_number') is-invalid @enderror"
        value="{{ old('jersey_number', $player->jersey_number ?? null) }}">
    @error('jersey_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="position" class="form-label">Posisi</label>
    <select id="position" name="position" class="form-select @error('position') is-invalid @enderror">
        <option value="">Pilih posisi</option>
        @foreach (\App\Models\Player::POSITION as $kode => $label)
            <option value="{{ $kode }}" @selected(old('position', $player->position ?? null) == $kode)>{{ $label }}</option>
        @endforeach
    </select>
    @error('position')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
