@extends('layouts.app')

@section('title', 'Edit Data Nilai')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Data Nilai</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('nilai.update', $nilai->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Mahasiswa</label>
                        <select name="mahasiswa_id" class="form-control @error('mahasiswa_id') is-invalid @enderror" required>
                            <option value="">Pilih Mahasiswa</option>
                            @foreach($mahasiswas as $mhs)
                                <option value="{{ $mhs->id }}" {{ old('mahasiswa_id', $nilai->mahasiswa_id) == $mhs->id ? 'selected' : '' }}>
                                    {{ $mhs->nim }} - {{ $mhs->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('mahasiswa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mata Kuliah</label>
                        <select name="mata_kuliah" class="form-control @error('mata_kuliah') is-invalid @enderror" required>
                            <option value="">Pilih Mata Kuliah</option>
                            <option value="Algoritma 1" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Algoritma 1' ? 'selected' : '' }}>Algoritma 1</option>
                            <option value="Algoritma 2" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Algoritma 2' ? 'selected' : '' }}>Algoritma 2</option>
                            <option value="Pemrograman Visual 1" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Pemrograman Visual 1' ? 'selected' : '' }}>Pemrograman Visual 1</option>
                            <option value="Pemrograman Visual 2" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Pemrograman Visual 2' ? 'selected' : '' }}>Pemrograman Visual 2</option>
                            <option value="Pemrograman Web 1" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Pemrograman Web 1' ? 'selected' : '' }}>Pemrograman Web 1</option>
                            <option value="Pemrograman Web 2" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Pemrograman Web 2' ? 'selected' : '' }}>Pemrograman Web 2</option>
                            <option value="Pemrograman Web 3" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Pemrograman Web 3' ? 'selected' : '' }}>Pemrograman Web 3</option>
                            <option value="Sistem Basis Data" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Sistem Basis Data' ? 'selected' : '' }}>Sistem Basis Data</option>
                            <option value="Multimedia" {{ old('mata_kuliah', $nilai->mata_kuliah) == 'Multimedia' ? 'selected' : '' }}>Multimedia</option>
                        </select>
                        @error('mata_kuliah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nilai (0-100)</label>
                        <input type="number" name="nilai" min="0" max="100" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai', $nilai->nilai) }}" required>
                        @error('nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection