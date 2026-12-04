@extends('layouts.admin')

@section('title', 'Dashboard')
@section('actions')
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn"><i data-lucide="external-link" aria-hidden="true"></i> Lihat website</a>
@endsection

@section('content')
@php
    $hour = (int) now()->format('H');
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
    $firstName = Str::of(auth()->user()->name ?? 'Admin')->explode(' ')->first();
    $tiles = [
        ['label' => 'Pesan belum dibaca', 'value' => $stats['unread_messages'], 'icon' => 'mail', 'route' => 'admin.messages.index', 'alert' => $stats['unread_messages'] > 0],
        ['label' => 'Layanan', 'value' => $stats['services'], 'icon' => 'layers', 'route' => 'admin.services.index'],
        ['label' => 'Portofolio', 'value' => $stats['portfolios'], 'icon' => 'briefcase', 'route' => 'admin.portfolios.index'],
        ['label' => 'Anggota tim', 'value' => $stats['team'], 'icon' => 'users', 'route' => 'admin.team.index'],
        ['label' => 'Partner & klien', 'value' => $stats['partners'], 'icon' => 'handshake', 'route' => 'admin.partners.index'],
        ['label' => 'Sertifikat', 'value' => $stats['certifications'], 'icon' => 'award', 'route' => 'admin.certifications.index'],
    ];
@endphp

<div class="hello">
    <div>
        <h2>{{ $greeting }}, {{ $firstName }}.</h2>
        <p>
            @if ($stats['unread_messages'] > 0)
                Ada {{ $stats['unread_messages'] }} pesan baru dari calon klien yang menunggu balasan.
            @else
                Semua pesan sudah dibaca. Saatnya memperbarui portofolio?
            @endif
        </p>
    </div>
    <span class="row-sub">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
</div>

<div class="tiles">
    @foreach ($tiles as $tile)
        <a href="{{ route($tile['route']) }}" class="tile {{ !empty($tile['alert']) ? 'tile--alert' : '' }}">
            <span class="tile__icon"><i data-lucide="{{ $tile['icon'] }}" aria-hidden="true"></i></span>
            <span class="tile__num">{{ $tile['value'] }}</span>
            <span class="tile__label">{{ $tile['label'] }}</span>
            <i class="tile__go" data-lucide="arrow-up-right" aria-hidden="true"></i>
        </a>
    @endforeach
</div>

<div class="dash">
    <section class="panel" aria-labelledby="inbox-title">
        <div class="panel__head">
            <div>
                <h2 id="inbox-title">Pesan terbaru</h2>
                <p>{{ $stats['messages'] }} pesan diterima sejauh ini</p>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="btn btn--sm">Semua pesan</a>
        </div>
        @if ($latestMessages->isEmpty())
            <x-admin.empty icon="inbox" title="Belum ada pesan" text="Pesan dari formulir kontak website akan muncul di sini." />
        @else
            <ul class="inbox">
                @foreach ($latestMessages as $msg)
                    <li class="{{ $msg->is_read ? '' : 'is-new' }}">
                        <a href="{{ route('admin.messages.show', $msg) }}">
                            <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($msg->name, 0, 1)) }}</span>
                            <span style="min-width:0">
                                <span class="inbox__who" style="display:block">{{ $msg->name }}@unless ($msg->is_read) <span class="badge badge--new" style="margin-left:.35rem">Baru</span>@endunless</span>
                                <span class="inbox__msg" style="display:block">{{ $msg->service_needed ? $msg->service_needed . ': ' : '' }}{{ $msg->message }}</span>
                            </span>
                            <span class="inbox__when">{{ $msg->created_at->locale('id')->diffForHumans(null, true) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="panel" aria-labelledby="quick-title">
        <div class="panel__head"><h2 id="quick-title">Pintasan</h2></div>
        <ul class="quick">
            <li><a href="{{ route('admin.portfolios.create') }}"><span class="quick__icon"><i data-lucide="plus" aria-hidden="true"></i></span> Tambah proyek ke portofolio</a></li>
            <li><a href="{{ route('admin.services.create') }}"><span class="quick__icon"><i data-lucide="plus" aria-hidden="true"></i></span> Tambah layanan baru</a></li>
            <li><a href="{{ route('admin.settings.edit') }}#hero"><span class="quick__icon"><i data-lucide="pencil" aria-hidden="true"></i></span> Ubah judul dan gambar hero</a></li>
            <li><a href="{{ route('admin.settings.edit') }}#stats"><span class="quick__icon"><i data-lucide="bar-chart-3" aria-hidden="true"></i></span> Perbarui angka pencapaian</a></li>
        </ul>
    </section>
</div>
@endsection
