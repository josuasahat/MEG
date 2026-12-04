@extends('layouts.admin')

@section('title', 'Edit portofolio')
@section('crumb')<a href="{{ route('admin.portfolios.index') }}">Portofolio</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.portfolios.update', $portfolio)" method="PUT" :back="route('admin.portfolios.index')" submit="Simpan perubahan" files>
    @include('admin.portfolios._form')
</x-admin.form-page>
@endsection
