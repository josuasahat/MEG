@extends('layouts.admin')

@section('title', 'Tambah nilai')
@section('crumb')<a href="{{ route('admin.company-values.index') }}">Nilai perusahaan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.company-values.store')" :back="route('admin.company-values.index')" submit="Tambah nilai">
    @include('admin.company-values._form')
</x-admin.form-page>
@endsection
