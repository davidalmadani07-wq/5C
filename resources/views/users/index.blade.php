@extends('layouts.app')

@section('judul', 'Pengguna')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-wrap gap-2 me-auto" role="search">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm w-auto"
                    placeholder="Cari nama atau email" aria-label="Cari nama atau email" size="28">
                <select name="level" class="form-select form-select-sm w-auto" aria-label="Semua level">
                    <option value="">Semua level</option>
                    @foreach (\App\Models\User::LEVEL as $kode => $label)
                        <option value="{{ $kode }}" @selected($level === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($cari !== '' || $level !== '')
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Pengguna
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th style="width: 40px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_user as $user)
                        <tr>
                            <td>{{ $semua_user->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge text-bg-{{ $user->isAdmin() ? 'primary' : 'secondary' }}">{{ \App\Models\User::LEVEL[$user->level] ?? $user->level }}</span></td>
                            <td>
                                @include('layouts.components.opsi', ['resource' => 'users', 'data' => $user, 'nama' => $user->name])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">Data pengguna tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $semua_user->links() }}
        </div>
    </div>
@endsection
