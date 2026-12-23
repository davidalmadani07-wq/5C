<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $venue->name ?? null) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="city" class="form-label">Kota</label>
    <input type="text" id="city" name="city" class="form-control @error('city') is-invalid @enderror"
        value="{{ old('city', $venue->city ?? null) }}">
    @error('city')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="address" class="form-label">Alamat</label>
    <input type="text" id="address" name="address" class="form-control @error('address') is-invalid @enderror"
        value="{{ old('address', $venue->address ?? null) }}">
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="phone" class="form-label">Telepon (opsional)</label>
    <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
        value="{{ old('phone', $venue->phone ?? null) }}">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="description" class="form-label">Deskripsi (opsional)</label>
    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $venue->description ?? null) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
