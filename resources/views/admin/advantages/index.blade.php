@extends('layouts.admin')

@section('title', 'Keunggulan')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.advantages.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah keunggulan</a>
@endsection

@section('content')
<div class="note"><i data-lucide="info" aria-hidden="true"></i><span>Poin-poin ini tampil sebagai daftar centang di bagian "Mengapa memilih kami?" pada website.</span></div>
<div class="panel">
    @if ($advantages->isEmpty())
        <x-admin.empty icon="badge-check" title="Belum ada poin keunggulan" text="Tulis alasan konkret mengapa klien memilih Anda." :href="route('admin.advantages.create')" cta="Tambah keunggulan" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Poin keunggulan</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($advantages as $advantage)
                        <tr>
                            <td class="num">{{ $advantage->order }}</td>
                            <td class="cell-main"><span class="row-title" style="font-weight:600">{{ $advantage->text }}</span></td>
                            <td><x-admin.status :active="$advantage->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.advantages.edit', $advantage)" what="poin keunggulan" />
                                <x-admin.delete :action="route('admin.advantages.destroy', $advantage)" what="poin keunggulan ini" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $advantages->links() }}
    @endif
</div>
@endsection
