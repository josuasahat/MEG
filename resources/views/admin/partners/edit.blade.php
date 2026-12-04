@extends('layouts.admin')

@section('title', 'Edit partner')
@section('crumb')<a href="{{ route('admin.partners.index') }}">Partner & klien</a>@endsection

@section('content')
<x-admin.form-page :action="route('admin.partners.update', $partner)" method="PUT" :back="route('admin.partners.index')" submit="Simpan perubahan" files>
    @include('admin.partners._form')
</x-admin.form-page>
@endsection
