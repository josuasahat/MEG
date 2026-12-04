@extends('layouts.admin')

@section('title', 'Edit layanan')
@section('crumb')<a href="{{ route('admin.services.index') }}">Layanan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.services.update', $service)" method="PUT" :back="route('admin.services.index')" submit="Simpan perubahan">
    @include('admin.services._form')
</x-admin.form-page>
@endsection
