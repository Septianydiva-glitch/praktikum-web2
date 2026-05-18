@extends('layouts.app')

@section('title', 'Data Nilai')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data Nilai Mahasiswa</h4>
        <a href="{{ route('nilai.create') }}" class="btn btn-success btn-sm">Tambah Nilai</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th>Nilai</th>
                    <th>Klasifikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nilais as $key => $nilai)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $nilai->mahasiswa->nim ?? '-' }}</td>
                    <td>{{ $nilai->mahasiswa->nama ?? '-' }}</td>
                    <td>{{ $nilai->mata_kuliah }}</td>
                    <td>{{ $nilai->nilai }}</td>
                    <td>
                        @php
                            $warna = match($nilai->klasifikasi) {
                                'A' => 'bg-success text-white',
                                'B' => 'bg-primary text-white',
                                'C' => 'bg-warning',
                                default => 'bg-danger text-white'
                            };
                        @endphp
                        <span class="badge {{ $warna }}">{{ $nilai->klasifikasi }}</span>
                    </td>
                    <td>
                        <a href="{{ route('nilai.show', $nilai->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('nilai.edit', $nilai->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data nilai</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection