@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="bg-white rounded-3 p-4 shadow-sm" style="max-width:1900px;">
    <div class="mb-3">
        <div class="text-secondary small">Nama</div>
        <div class="fw-semibold">{{ $message->name }}</div>
    </div>
    <div class="mb-3">
        <div class="text-secondary small">Email</div>
        <div class="fw-semibold">
            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
        </div>
    </div>
    <div class="mb-3">
        <div class="text-secondary small">Kebutuhan Proyek</div>
        <div class="fw-semibold">{{ $message->service_needed ?: '-' }}</div>
    </div>
    <div class="mb-3">
        <div class="text-secondary small">Tanggal Masuk</div>
        <div class="fw-semibold">{{ $message->created_at->format('d M Y, H:i') }} WIB</div>
    </div>
    <div class="mb-4">
        <div class="text-secondary small">Pesan</div>
        <div class="border rounded-3 p-3 bg-light" style="white-space: pre-wrap;">{{ $message->message }}</div>
    </div>

    <div class="d-flex gap-2">
        <a href="mailto:{{ $message->email }}" class="btn btn-brand">
            <i class="bi bi-reply"></i> Balas via Email
        </a>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="ms-auto" onsubmit="return confirm('Yakin hapus pesan ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
        </form>
    </div>
</div>
@endsection
