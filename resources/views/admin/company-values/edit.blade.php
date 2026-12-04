@extends('layouts.admin')

@section('title', 'Edit nilai')
@section('crumb')<a href="{{ route('admin.company-values.index') }}">Nilai perusahaan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.company-values.update', $companyValue)" method="PUT" :back="route('admin.company-values.index')" submit="Simpan perubahan">
    @include('admin.company-values._form')
</x-admin.form-page>
@endsection
