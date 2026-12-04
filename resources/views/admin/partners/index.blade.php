@extends('layouts.admin')

@section('title', 'Partner & klien')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.partners.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah partner</a>
@endsection

@section('content')
<div class="panel">
    @if ($partners->isEmpty())
        <x-admin.empty icon="handshake" title="Belum ada partner atau klien" text="Logo partner berjalan otomatis di website sebagai bukti kepercayaan." :href="route('admin.partners.create')" cta="Tambah partner" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Logo</th><th>Nama</th><th>Website</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($partners as $partner)
                        <tr>
                            <td class="num">{{ $partner->order }}</td>
                            <td class="cell-media">
                                @if ($partner->logo_url)
                                    <img src="{{ $partner->logo_url }}" alt="" class="thumb thumb--contain">
                                @else
                                    <span class="thumb-empty"><i data-lucide="building-2" aria-hidden="true"></i></span>
                                @endif
                            </td>
                            <td class="cell-main"><div class="row-title">{{ $partner->name }}</div></td>
                            <td data-label="Website">
                                @if ($partner->website_url)
                                    <a href="{{ $partner->website_url }}" target="_blank" rel="noopener" class="row-sub">{{ Str::limit(preg_replace('#^https?://#', '', $partner->website_url), 32) }}</a>
                                @else
                                    <span class="row-sub">-</span>
                                @endif
                            </td>
                            <td><x-admin.status :active="$partner->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.partners.edit', $partner)" :what="$partner->name" />
                                <x-admin.delete :action="route('admin.partners.destroy', $partner)" :what="'partner ' . $partner->name" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $partners->links() }}
    @endif
</div>
@endsection
