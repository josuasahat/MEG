@extends('layouts.admin')

@section('title', 'Tambah anggota tim')
@section('crumb')<a href="{{ route('admin.team.index') }}">Tim</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.team.store')" :back="route('admin.team.index')" submit="Tambah anggota" files>
    @include('admin.team._form')
</x-admin.form-page>
@endsection
