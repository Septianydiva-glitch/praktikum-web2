@extends('layouts.app')

@section('title', 'Detail Data Nilai')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detail Data Nilai</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">NIM</th>
                        <td>{{ $nilai->mahasiswa->nim ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Mahasiswa</th>
                        <td>{{ $nilai->mahasiswa->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Mata Kuliah</th>
                        <td>{{ $nilai->mata_kuliah }}</td>
                    </tr>
                    <tr>
                        <th>Nilai</th>
                        <td>{{ $nilai->nilai }}</td>
                    </tr>
                    <tr>
                        <th>Klasifikasi</th>
                        <td>
                            @php
                                $warna = match($nilai->klasifikasi) {
                                    'A' => 'bg-success text-white',
                                    'B' => 'bg-primary text-white',
                                    'C' => 'bg-warning',
                                    default => 'bg-danger text-white'
                                };
                            @endphp
                            <span class="badge {{ $warna }} p-2">{{ $nilai->klasifikasi }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $nilai->created_at->format('d-m-Y H:i:s') }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('nilai.edit', $nilai->id) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection