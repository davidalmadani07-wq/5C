<div class="mb-3">
    <label for="name" class="form-label">Nama tim</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $team->name ?? null) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="user_id" class="form-label">Manajer</label>
    <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
        <option value="">Pilih manajer</option>
        @foreach ($semua_user as $user)
            <option value="{{ $user->id }}" @selected(old('user_id', $team->user_id ?? null) == $user->id)>{{ $user->name }}</option>
        @endforeach
    </select>
    @error('user_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
