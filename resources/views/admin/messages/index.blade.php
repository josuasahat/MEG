@extends('layouts.admin')

@section('title', 'Pesan masuk')
@section('crumb', 'Ikhtisar')

@section('content')
<div class="panel">
    @if ($messages->isEmpty())
        <x-admin.empty icon="inbox" title="Kotak masuk kosong" text="Pesan dari formulir kontak website akan muncul di sini." />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Pengirim</th><th>Kebutuhan</th><th>Masuk</th><th>Status</th><th class="actions"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($messages as $msg)
                        <tr class="{{ $msg->is_read ? '' : 'row-unread' }}">
                            <td class="cell-main">
                                <a href="{{ route('admin.messages.show', $msg) }}" class="row-title" style="text-decoration:none">{{ $msg->name }}</a>
                                <div class="row-sub">{{ $msg->email }}</div>
                                <div class="row-sub" style="max-width:46ch;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $msg->message }}</div>
                            </td>
                            <td data-label="Kebutuhan">{{ $msg->service_needed ?: '-' }}</td>
                            <td data-label="Masuk"><span class="row-sub" style="white-space:nowrap" title="{{ $msg->created_at->format('d M Y H:i') }}">{{ $msg->created_at->locale('id')->diffForHumans() }}</span></td>
                            <td>
                                @if ($msg->is_read)
                                    <span class="badge badge--off">Dibaca</span>
                                @else
                                    <span class="badge badge--new">Baru</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn--sm"><i data-lucide="mail-open" aria-hidden="true"></i> Buka</a>
                                <x-admin.delete :action="route('admin.messages.destroy', $msg)" :what="'pesan dari ' . $msg->name" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $messages->links() }}
    @endif
</div>
@endsection
