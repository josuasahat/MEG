@extends('layouts.admin')

@section('title', 'Nilai Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Nilai Perusahaan (Core Values)</h6>
    <a href="{{ route('admin.company-values.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Nilai
    </a>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Urutan</th>
                    <th>Judul</th>
                    <th>Icon</th>
                    <th>Warna</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companyValues as $value)
                    <tr>
                        <td>{{ $value->order }}</td>
                        <td>{{ $value->title }}</td>
                        <td><code>{{ $value->icon }}</code></td>
                        <td class="text-capitalize">{{ $value->color }}</td>
                        <td>
                            @if ($value->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.company-values.edit', $value) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.company-values.destroy', $value) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus nilai perusahaan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary">Belum ada nilai perusahaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $companyValues->links() }}</div>
</div>
@endsection
