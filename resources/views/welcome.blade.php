@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="text-center mb-4">
            <h3>Selamat Datang, di aplikasi praktikum web 2</h3>
            <p>Silahkan Login dengan username dan password anda</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('auth.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="silahkan masukan username anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="silahkan masukan password anda" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('register') }}" class="btn btn-success btn-sm">Register</a>
                        <button type="submit" class="btn btn-primary btn-sm">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection