@extends('layouts.admin')

@section('title', 'Sertifikat & Penghargaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Sertifikat & Penghargaan</h6>
    <a href="{{ route('admin.certifications.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah
    </a>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Logo/Badge</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($certifications as $item)
                    <tr>
                        <td>
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" style="width:50px;height:50px;object-fit:contain;background:#f8f9fa;" class="rounded p-1">
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>
                            @if ($item->type === 'award')
                                <span class="badge bg-warning text-dark">Penghargaan</span>
                            @else
                                <span class="badge bg-info text-dark">Sertifikat</span>
                            @endif
                        </td>
                        <td>{{ $item->issuer ?: '-' }}</td>
                        <td>{{ $item->year ?: '-' }}</td>
                        <td>
                            @if ($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.certifications.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.certifications.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary">Belum ada sertifikat/penghargaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $certifications->links() }}</div>
</div>
@endsection
