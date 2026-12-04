@extends('layouts.admin')

@section('title', 'Portofolio')
@section('crumb', 'Konten website')
@section('actions')
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> Tambah portofolio</a>
@endsection

@section('content')
<div class="panel">
    @if ($portfolios->isEmpty())
        <x-admin.empty icon="briefcase" title="Belum ada portofolio" text="Proyek yang ditambahkan tampil di galeri portofolio, lengkap dengan filter kategori." :href="route('admin.portfolios.create')" cta="Tambah proyek pertama" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th class="num">#</th><th>Gambar</th><th>Proyek</th><th>Teknologi</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($portfolios as $portfolio)
                        <tr>
                            <td class="num">{{ $portfolio->order }}</td>
                            <td class="cell-media">
                                @if ($portfolio->image_url)
                                    <img src="{{ $portfolio->image_url }}" alt="" class="thumb">
                                @else
                                    <span class="thumb-empty"><i data-lucide="image" aria-hidden="true"></i></span>
                                @endif
                            </td>
                            <td class="cell-main">
                                <div class="row-title">{{ $portfolio->title }}</div>
                                <div class="row-sub">{{ collect([$portfolio->category, $portfolio->client_name])->filter()->implode(', untuk ') ?: 'Tanpa kategori' }}</div>
                            </td>
                            <td data-label="Teknologi"><span class="row-sub">{{ implode(', ', array_slice($portfolio->tags ?? [], 0, 3)) ?: '-' }}</span></td>
                            <td><x-admin.status :active="$portfolio->is_active" /></td>
                            <td class="actions">
                                <x-admin.edit-link :href="route('admin.portfolios.edit', $portfolio)" :what="$portfolio->title" />
                                <x-admin.delete :action="route('admin.portfolios.destroy', $portfolio)" :what="'portofolio ' . $portfolio->title" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $portfolios->links() }}
    @endif
</div>
@endsection
