@extends('layouts.admin')

@section('title', 'Edit Keunggulan')

@section('content')
<div class="bg-white rounded-3 p-4 shadow-sm" style="max-width:1900px;">
    <form method="POST" action="{{ route('admin.advantages.update', $advantage) }}">
        @csrf
        @method('PUT')
        @include('admin.advantages._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
            <a href="{{ route('admin.advantages.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
