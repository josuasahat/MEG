@extends('layouts.admin')

@section('title', 'Tambah Portofolio')

@section('content')
<div class="bg-white rounded-3 p-4 shadow-sm" style="max-width:1900px;">
    <form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.portfolios._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-brand">Simpan</button>
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
