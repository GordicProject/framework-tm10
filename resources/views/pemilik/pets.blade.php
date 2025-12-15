@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0">Data Hewan Peliharaan Saya</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <strong>Pemilik:</strong> {{ $pemilik->nama }}<br>
                        <strong>Alamat:</strong> {{ $pemilik->alamat }}<br>
                        <strong>Telepon:</strong> {{ $pemilik->telepon }}
                    </div>

                    <h5 class="mb-3">Daftar Hewan Peliharaan</h5>

                    @if($pets->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pet</th>
                                        <th>Ras Hewan</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Warna</th>
                                        <th>Ciri Khas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pets as $index => $pet)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $pet->nama }}</td>
                                            <td>{{ $pet->rasHewan->namaras ?? '-' }}</td>
                                            <td>{{ $pet->tgllahir ? date('d-m-Y', strtotime($pet->tgllahir)) : '-' }}</td>
                                            <td>{{ $pet->jeniskelamin }}</td>
                                            <td>{{ $pet->warna }}</td>
                                            <td>{{ $pet->cirikhas }}</td>
                                            <td>
                                                <a href="{{ route('pemilik.pets.show', $pet->idpet) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i> Anda belum memiliki data hewan peliharaan.
                        </div>
                    @endif

                    <div class="mt-3">
                        <a href="{{ url('/home') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
