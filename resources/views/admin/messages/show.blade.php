@extends('layouts.admin')

@section('title', 'Pesan dari ' . $message->name)
@section('crumb')<a href="{{ route('admin.messages.index') }}">Pesan masuk</a>@endsection
@section('actions')
    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->service_needed ?: 'Pesan Anda di website PT Main Epic Global')) }}" class="btn btn--primary"><i data-lucide="reply" aria-hidden="true"></i> Balas via email</a>
@endsection

@section('content')
<div class="letter">
    <article class="panel">
        <div class="panel__head">
            <div>
                <h2>{{ $message->service_needed ?: 'Pesan umum' }}</h2>
                <p>Masuk {{ $message->created_at->locale('id')->translatedFormat('l, d F Y, H:i') }} WIB</p>
            </div>
        </div>
        <div class="letter__body">{{ $message->message }}</div>
    </article>

    <aside class="panel">
        <ul class="meta">
            <li><span>Nama</span><strong>{{ $message->name }}</strong></li>
            <li>
                <span>Email</span>
                <strong><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></strong>
            </li>
            <li><span>Kebutuhan proyek</span><strong>{{ $message->service_needed ?: 'Belum ditentukan' }}</strong></li>
            <li><span>Diterima</span><strong>{{ $message->created_at->locale('id')->diffForHumans() }}</strong></li>
        </ul>
        <div class="form-foot" style="position:static">
            <a href="{{ route('admin.messages.index') }}" class="btn btn--sm"><i data-lucide="arrow-left" aria-hidden="true"></i> Kembali</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" data-confirm="Pesan dari {{ $message->name }} akan dihapus permanen." style="margin-left:auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--sm btn--danger"><i data-lucide="trash-2" aria-hidden="true"></i> Hapus</button>
            </form>
        </div>
    </aside>
</div>
@endsection
