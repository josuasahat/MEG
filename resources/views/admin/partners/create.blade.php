@extends('layouts.admin')

@section('title', 'Tambah partner')
@section('crumb')<a href="{{ route('admin.partners.index') }}">Partner & klien</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.partners.store')" :back="route('admin.partners.index')" submit="Tambah partner" files>
    @include('admin.partners._form')
</x-admin.form-page>
@endsection
