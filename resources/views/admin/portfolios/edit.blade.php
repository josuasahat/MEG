@extends('layouts.admin')

@section('title', 'Edit Portofolio')

@section('content')
<div class="bg-white rounded-3 p-4 shadow-sm" style="max-width:1900px;">
    <form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.portfolios._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
