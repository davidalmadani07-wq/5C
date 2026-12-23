{{-- Tombol ubah dan hapus. Dipanggil dengan: $resource, $data, dan $nama. --}}
<div class="btn-group btn-group-sm">
    <a href="{{ route($resource.'.edit', $data) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $nama }}">
        <i class="bi bi-pencil" aria-hidden="true"></i>
    </a>
    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
        data-bs-target="#modal-hapus-{{ $data->id }}" aria-label="Hapus {{ $nama }}">
        <i class="bi bi-trash" aria-hidden="true"></i>
    </button>
</div>
@include('layouts.components.modal-hapus', [
    'id' => $data->id,
    'nama' => $nama,
    'url' => route($resource.'.destroy', $data),
])
