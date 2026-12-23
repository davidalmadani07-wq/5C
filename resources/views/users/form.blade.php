<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $user->name ?? null) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? null) }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="level" class="form-label">Level</label>
    <select id="level" name="level" class="form-select @error('level') is-invalid @enderror">
        @foreach (\App\Models\User::LEVEL as $kode => $label)
            <option value="{{ $kode }}" @selected(old('level', $user->level ?? 'pelanggan') === $kode)>{{ $label }}</option>
        @endforeach
    </select>
    @error('level')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" autocomplete="new-password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @isset($user)
        <div class="form-text">Kosongkan jika password tidak diubah.</div>
    @endisset
</div>
<div class="mb-3">
    <label for="password_confirmation" class="form-label">Konfirmasi password</label>
    <input type="password" autocomplete="new-password" id="password_confirmation" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror">
    @error('password_confirmation')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
