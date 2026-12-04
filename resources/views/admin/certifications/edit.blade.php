@extends('layouts.admin')

@section('title', 'Edit sertifikat')
@section('crumb')<a href="{{ route('admin.certifications.index') }}">Sertifikat & penghargaan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.certifications.update', $certification)" method="PUT" :back="route('admin.certifications.index')" submit="Simpan perubahan" files>
    @include('admin.certifications._form')
</x-admin.form-page>
@endsection
