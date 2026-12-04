@extends('layouts.admin')

@section('title', 'Sertifikat & penghargaan')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.certifications.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah</a>
@endsection

@section('content')
<div class="panel">
    @if ($certifications->isEmpty())
        <x-admin.empty icon="award" title="Belum ada sertifikat atau penghargaan" text="Tambahkan sertifikasi dan penghargaan untuk memperkuat kredibilitas di website." :href="route('admin.certifications.create')" cta="Tambah sertifikat" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Badge</th><th>Nama</th><th>Jenis</th><th>Penerbit</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($certifications as $item)
                        <tr>
                            <td class="num">{{ $item->order }}</td>
                            <td class="cell-media">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="" class="thumb thumb--contain">
                                @else
                                    <span class="thumb-empty"><i data-lucide="{{ $item->type === 'award' ? 'trophy' : 'badge-check' }}" aria-hidden="true"></i></span>
                                @endif
                            </td>
                            <td class="cell-main"><div class="row-title">{{ $item->name }}</div></td>
                            <td>
                                @if ($item->type === 'award')
                                    <span class="badge badge--gold">Penghargaan</span>
                                @else
                                    <span class="badge badge--teal">Sertifikat</span>
                                @endif
                            </td>
                            <td data-label="Penerbit"><span class="row-sub">{{ collect([$item->issuer, $item->year])->filter()->implode(', ') ?: '-' }}</span></td>
                            <td><x-admin.status :active="$item->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.certifications.edit', $item)" :what="$item->name" />
                                <x-admin.delete :action="route('admin.certifications.destroy', $item)" :what="$item->name" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $certifications->links() }}
    @endif
</div>
@endsection
