@extends('layouts.admin')

@section('title', 'Tambah layanan')
@section('crumb')<a href="{{ route('admin.services.index') }}">Layanan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.services.store')" :back="route('admin.services.index')" submit="Tambah layanan">
    @include('admin.services._form')
</x-admin.form-page>
@endsection
