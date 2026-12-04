@extends('layouts.admin')

@section('title', 'Nilai perusahaan')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.company-values.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah nilai</a>
@endsection

@section('content')
@php $swatch = ['gold' => '#d89319', 'navy' => '#203e7a', 'teal' => '#59b0ba']; @endphp
<div class="panel">
    @if ($companyValues->isEmpty())
        <x-admin.empty icon="gem" title="Belum ada nilai perusahaan" text="Nilai tampil sebagai deretan benang berwarna di bawah bagian Tentang." :href="route('admin.company-values.create')" cta="Tambah nilai" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Nilai</th><th>Warna</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($companyValues as $value)
                        <tr>
                            <td class="num">{{ $value->order }}</td>
                            <td class="cell-main">
                                <span class="code"><i data-lucide="{{ $value->icon ?: 'sparkles' }}" aria-hidden="true"></i></span>
                                <span class="row-title" style="margin-left:.5rem">{{ $value->title }}</span>
                                <div class="row-sub" style="margin-top:.25rem">{{ Str::limit($value->description, 90) }}</div>
                            </td>
                            <td data-label="Warna"><span style="display:inline-flex;align-items:center;gap:.4rem"><span class="swatch" style="background:{{ $swatch[$value->color] ?? '#d89319' }}"></span>{{ ucfirst($value->color) }}</span></td>
                            <td><x-admin.status :active="$value->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.company-values.edit', $value)" :what="$value->title" />
                                <x-admin.delete :action="route('admin.company-values.destroy', $value)" :what="'nilai ' . $value->title" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $companyValues->links() }}
    @endif
</div>
@endsection
