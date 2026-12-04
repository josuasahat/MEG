@extends('layouts.admin')

@section('title', 'Tambah sertifikat')
@section('crumb')<a href="{{ route('admin.certifications.index') }}">Sertifikat & penghargaan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.certifications.store')" :back="route('admin.certifications.index')" submit="Tambah" files>
    @include('admin.certifications._form')
</x-admin.form-page>
@endsection
