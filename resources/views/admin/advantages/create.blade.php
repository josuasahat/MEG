@extends('layouts.admin')

@section('title', 'Tambah keunggulan')
@section('crumb')<a href="{{ route('admin.advantages.index') }}">Keunggulan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.advantages.store')" :back="route('admin.advantages.index')" submit="Tambah keunggulan">
    @include('admin.advantages._form')
</x-admin.form-page>
@endsection
