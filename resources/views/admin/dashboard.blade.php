@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

@php
    $cards = [
        ['label' => 'Total Layanan', 'value' => $stats['services'], 'icon' => 'bi-gear-fill', 'accent' => 'gold'],
        ['label' => 'Total Portofolio', 'value' => $stats['portfolios'], 'icon' => 'bi-briefcase-fill', 'accent' => 'teal'],
        ['label' => 'Anggota Tim', 'value' => $stats['team'], 'icon' => 'bi-people-fill', 'accent' => 'navy'],
        ['label' => 'Partner/Klien', 'value' => $stats['partners'], 'icon' => 'bi-diagram-3-fill', 'accent' => 'teal'],
        ['label' => 'Sertifikat/Penghargaan', 'value' => $stats['certifications'], 'icon' => 'bi-award-fill', 'accent' => 'gold'],
        ['label' => 'Pesan Belum Dibaca', 'value' => $stats['unread_messages'], 'icon' => 'bi-envelope-fill', 'accent' => 'danger', 'sub' => 'dari ' . $stats['messages'] . ' total pesan'],
    ];
@endphp

<div class="mb-4">
    <p class="text-secondary small mb-0">Ringkasan konten dan aktivitas company profile.</p>
</div>

<div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-4">
    @foreach ($cards as $card)
        <div class="col">
            <div class="bg-white rounded-3 p-3 shadow-sm h-100 border-start border-4 border-{{ $card['accent'] }}">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary text-uppercase small fw-semibold" style="font-size:.7rem; letter-spacing:.03em;">
                        {{ $card['label'] }}
                    </span>
                    <i class="bi {{ $card['icon'] }} text-{{ $card['accent'] }}"></i>
                </div>
                <div class="fs-3 fw-bold {{ isset($card['sub']) ? 'text-danger' : '' }}">
                    {{ $card['value'] }}
                </div>
                @isset($card['sub'])
                    <div class="text-secondary small">{{ $card['sub'] }}</div>
                @endisset
            </div>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Pesan Masuk Terbaru</h6>
        <a href="{{ route('admin.messages.index') }}" class="small text-decoration-none fw-semibold">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    @if ($latestMessages->isEmpty())
        <div class="text-center py-4">
            <i class="bi bi-inbox fs-2 text-secondary d-block mb-2"></i>
            <p class="text-secondary small mb-0">Belum ada pesan masuk.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-secondary text-uppercase" style="font-size:.7rem; letter-spacing:.03em;">
                        <th class="fw-semibold">Nama</th>
                        <th class="fw-semibold">Email</th>
                        <th class="fw-semibold">Pesan</th>
                        <th class="fw-semibold">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestMessages as $msg)
                        <tr>
                            <td class="fw-semibold">{{ $msg->name }}</td>
                            <td class="text-secondary">{{ $msg->email }}</td>
                            <td class="text-truncate text-secondary" style="max-width:250px;">
                                {{ $msg->message }}
                            </td>
                            <td>
                                @if ($msg->is_read)
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Dibaca</span>
                                @else
                                    <span class="badge badge-gold">Baru</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.messages.show', $msg) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection