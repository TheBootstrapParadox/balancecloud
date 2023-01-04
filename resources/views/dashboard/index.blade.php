@extends('layouts.app')

@push('js')
<script src="{{ asset('/js/admin.js')}}"></script>
@endpush

@section('title', 'Dashboard | Admin')

@section('content')
<div id="content" />
@endsection