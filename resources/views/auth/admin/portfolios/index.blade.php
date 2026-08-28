@extends('layouts.admin')

@section('title', 'Kelola Portofolio')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Portofolio</h6>
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Portofolio
    </a>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $portfolio)
                    <tr>
                        <td>
                            @if ($portfolio->image_url)
                                <img src="{{ $portfolio->image_url }}" style="width:60px;height:45px;object-fit:cover;" class="rounded">
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td>{{ $portfolio->title }}</td>
                        <td>{{ $portfolio->category }}{{ $portfolio->client_name ? ' · '.$portfolio->client_name : '' }}</td>
                        <td>
                            @if ($portfolio->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus portofolio ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary">Belum ada portofolio.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $portfolios->links() }}</div>
</div>
@endsection
