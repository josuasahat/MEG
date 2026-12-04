@extends('layouts.admin')

@section('title', 'Tim')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.team.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah anggota</a>
@endsection

@section('content')
<div class="panel">
    @if ($team->isEmpty())
        <x-admin.empty icon="users" title="Belum ada anggota tim" text="Kenalkan orang-orang di balik proyek Anda. Bagian Tim di website muncul otomatis setelah ada anggota." :href="route('admin.team.create')" cta="Tambah anggota" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($team as $member)
                        <tr>
                            <td class="num">{{ $member->order }}</td>
                            <td class="cell-media">
                                @if ($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="" class="thumb thumb--round">
                                @else
                                    <span class="avatar" aria-hidden="true">{{ collect(preg_split('/\s+/', trim($member->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
                                @endif
                            </td>
                            <td class="cell-main"><div class="row-title">{{ $member->name }}</div></td>
                            <td data-label="Jabatan">{{ $member->role }}</td>
                            <td><x-admin.status :active="$member->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.team.edit', $member)" :what="$member->name" />
                                <x-admin.delete :action="route('admin.team.destroy', $member)" :what="'anggota tim ' . $member->name" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $team->links() }}
    @endif
</div>
@endsection
