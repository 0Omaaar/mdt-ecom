@extends('admin.base')

@section('title', 'Assistance')

@section('content')
    @include('admin.workspace-heading', ['title' => 'Assistance'])
    @include('admin.support.inbox')
@endsection

@section('script')
    <script src="{{ asset('assets/mdt-support.js') }}" defer></script>
    <script src="{{ asset('assets/admin/js/mdt-support-inbox.js') }}" defer></script>
@endsection
