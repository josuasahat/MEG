@extends('layouts.admin')

@section('title', 'Kelola Partner/Klien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Partner/Klien</h6>
    <a href="{{ route('admin.partners.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Partner
    </a>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Logo</th>
                    <th>Nama</th>
                    <th>Website</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($partners as $partner)
                    <tr>
                        <td>
                            @if ($partner->logo_url)
                                <img src="{{ $partner->logo_url }}" style="width:70px;height:40px;object-fit:contain;background:#f8f9fa;" class="rounded p-1">
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td>{{ $partner->name }}</td>
                        <td>
                            @if ($partner->website_url)
                                <a href="{{ $partner->website_url }}" target="_blank" class="small">{{ $partner->website_url }}</a>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($partner->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus partner ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary">Belum ada partner/klien.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $partners->links() }}</div>
</div>
@endsection
