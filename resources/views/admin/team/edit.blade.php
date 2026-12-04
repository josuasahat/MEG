@extends('layouts.admin')

@section('title', 'Edit anggota tim')
@section('crumb')<a href="{{ route('admin.team.index') }}">Tim</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.team.update', $member)" method="PUT" :back="route('admin.team.index')" submit="Simpan perubahan" files>
    @include('admin.team._form')
</x-admin.form-page>
@endsection
