@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-4">
    <div class="col">
        <div class="bg-white rounded-3 p-4 shadow-sm h-100">
            <div class="text-secondary small mb-1">Total Layanan</div>
            <div class="fs-3 fw-bold">{{ $stats['services'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="bg-white rounded-3 p-4 shadow-sm h-100">
            <div class="text-secondary small mb-1">Total Portofolio</div>
            <div class="fs-3 fw-bold">{{ $stats['portfolios'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="bg-white rounded-3 p-4 shadow-sm h-100">
            <div class="text-secondary small mb-1">Anggota Tim</div>
            <div class="fs-3 fw-bold">{{ $stats['team'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="bg-white rounded-3 p-4 shadow-sm h-100">
            <div class="text-secondary small mb-1">Partner/Klien</div>
            <div class="fs-3 fw-bold">{{ $stats['partners'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="bg-white rounded-3 p-4 shadow-sm h-100">
            <div class="text-secondary small mb-1">Sertifikat/Penghargaan</div>
            <div class="fs-3 fw-bold">{{ $stats['certifications'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="bg-white rounded-3 p-4 shadow-sm h-100">
            <div class="text-secondary small mb-1">Pesan Belum Dibaca</div>
            <div class="fs-3 fw-bold text-danger">{{ $stats['unread_messages'] }}</div>
            <div class="text-secondary small">dari {{ $stats['messages'] }} total pesan</div>
        </div>
    </div>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Pesan Masuk Terbaru</h6>
        <a href="{{ route('admin.messages.index') }}" class="small">Lihat Semua &rarr;</a>
    </div>
    @if ($latestMessages->isEmpty())
        <p class="text-secondary small mb-0">Belum ada pesan masuk.</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-secondary small">
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestMessages as $msg)
                        <tr>
                            <td>{{ $msg->name }}</td>
                            <td>{{ $msg->email }}</td>
                            <td class="text-truncate" style="max-width:250px;">{{ $msg->message }}</td>
                            <td>
                                @if ($msg->is_read)
                                    <span class="badge bg-secondary">Dibaca</span>
                                @else
                                    <span class="badge badge-gold">Baru</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm btn-outline-secondary">Lihat</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
