@extends('layouts.app')

@section('title', 'Halaman Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center border-0 bg-transparent">
                <h4 class="mb-0">Halaman Register</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('auth.register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="silahkan masukan nama anda" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="silahkan masukan username anda" value="{{ old('username') }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="silahkan masukan password anda, minimal 8 karakter" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/" class="btn btn-success btn-sm">Back to Login</a>
                        <button type="submit" class="btn btn-primary btn-sm">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection