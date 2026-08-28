@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $msg)
                    <tr class="{{ $msg->is_read ? '' : 'fw-semibold' }}">
                        <td>{{ $msg->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $msg->name }}</td>
                        <td>{{ $msg->email }}</td>
                        <td>{{ $msg->service_needed ?: '-' }}</td>
                        <td>
                            @if ($msg->is_read)
                                <span class="badge bg-secondary">Dibaca</span>
                            @else
                                <span class="badge badge-gold">Baru</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pesan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $messages->links() }}</div>
</div>
@endsection
