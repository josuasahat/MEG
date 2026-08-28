@extends('layouts.admin')

@section('title', 'Tambah Sertifikat/Penghargaan')

@section('content')
<div class="bg-white rounded-3 p-4 shadow-sm" style="max-width:1900px;">
    <form method="POST" action="{{ route('admin.certifications.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.certifications._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-brand">Simpan</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
