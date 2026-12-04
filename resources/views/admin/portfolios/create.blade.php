@extends('layouts.admin')

@section('title', 'Tambah portofolio')
@section('crumb')<a href="{{ route('admin.portfolios.index') }}">Portofolio</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.portfolios.store')" :back="route('admin.portfolios.index')" submit="Tambah portofolio" files>
    @include('admin.portfolios._form')
</x-admin.form-page>
@endsection
