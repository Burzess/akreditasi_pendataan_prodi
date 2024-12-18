@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')

    <div class="container mt-4">
        <div id="dynamic-content">
        </div>
    </div>
@endsection
