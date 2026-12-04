@extends('layouts.admin')

@section('title', 'Edit keunggulan')
@section('crumb')<a href="{{ route('admin.advantages.index') }}">Keunggulan</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.advantages.update', $advantage)" method="PUT" :back="route('admin.advantages.index')" submit="Simpan perubahan">
    @include('admin.advantages._form')
</x-admin.form-page>
@endsection
