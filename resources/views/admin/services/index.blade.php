@extends('layouts.admin')

@section('title', 'Layanan')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.services.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah layanan</a>
@endsection

@section('content')
<div class="panel">
    @if ($services->isEmpty())
        <x-admin.empty icon="layers" title="Belum ada layanan" text="Layanan tampil sebagai daftar interaktif di bagian Layanan pada website." :href="route('admin.services.create')" cta="Tambah layanan pertama" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Layanan</th><th>Benefit</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td class="num">{{ $service->order }}</td>
                            <td class="cell-main">
                                <span class="code"><i data-lucide="{{ $service->icon ?: 'monitor' }}" aria-hidden="true"></i></span>
                                <span class="row-title" style="margin-left:.5rem">{{ $service->title }}</span>
                                <div class="row-sub" style="margin-top:.25rem">{{ Str::limit($service->description, 90) }}</div>
                            </td>
                            <td data-label="Benefit">{{ count($service->benefits ?? []) }} poin</td>
                            <td><x-admin.status :active="$service->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.services.edit', $service)" :what="$service->title" />
                                <x-admin.delete :action="route('admin.services.destroy', $service)" :what="'layanan ' . $service->title" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $services->links() }}
    @endif
</div>
@endsection
