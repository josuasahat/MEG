@extends('layouts.admin')

@section('title', 'Kelola Tim')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Anggota Tim</h6>
    <a href="{{ route('admin.team.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Anggota
    </a>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($team as $member)
                    <tr>
                        <td>
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" style="width:45px;height:45px;object-fit:cover;" class="rounded-circle">
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->role }}</td>
                        <td>
                            @if ($member->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.team.edit', $member) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.team.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus anggota tim ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary">Belum ada anggota tim.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $team->links() }}</div>
</div>
@endsection
