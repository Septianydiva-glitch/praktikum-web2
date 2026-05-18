@extends('layouts.app')

@section('title', 'Halaman Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <a href="{{ route('home') }}" class="btn btn-secondary mb-3">Kembali</a>
        <h4 class="mb-3">Profile User</h4>
        <table class="table table-bordered">
            <tr>
                <th width="35%">Nama</th>
                <td>{{ Auth::user()->nama }}</td>
            </tr>
            <tr>
                <th>Username</th>
                <td>{{ Auth::user()->username }}</td>
            </tr>
            <tr>
                <th>Tanggal Register</th>
                <td>{{ Auth::user()->created_at->format('Y-m-d H:i:s') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection