@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Halo, Selamat datang User {{ Auth::user()->nama }}</h3>
        <p>Ini adalah halaman Home</p>
    </div>
</div>
@endsection