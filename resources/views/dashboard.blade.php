@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h2>Repository Dashboard</h2>
    <hr>
    <div class="row">
        <!-- Card 1 -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h4 class="card-title">Total Pengguna</h4>
                    <p class="card-text">Pengguna Terdaftar</p>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h4 class="card-title">Total File</h4>
                    <p class="card-text">File Terbaca</p>
                </div>
            </div>
        </div>
    </div>

@endsection
