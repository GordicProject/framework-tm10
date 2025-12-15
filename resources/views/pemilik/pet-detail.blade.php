@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0">Detail Hewan Peliharaan</h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2 mb-3">Informasi Pet</h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Pet</th>
                                    <td>: {{ $pet->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Ras Hewan</th>
                                    <td>: {{ $pet->rasHewan->namaras ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Hewan</th>
                                    <td>: {{ $pet->rasHewan->jenisHewan->namajenis ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>: {{ $pet->tgllahir ? date('d-m-Y', strtotime($pet->tgllahir)) : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>: {{ $pet->jeniskelamin }}</td>
                                </tr>
                                <tr>
                                    <th>Warna</th>
                                    <td>: {{ $pet->warna }}</td>
                                </tr>
                                <tr>
                                    <th>Ciri Khas</th>
                                    <td>: {{ $pet->cirikhas }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2 mb-3">Informasi Pemilik</h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Pemilik</th>
                                    <td>: {{ $pemilik->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>: {{ $pemilik->alamat }}</td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td>: {{ $pemilik->telepon }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>: {{ $pemilik->email ?? '-' }}</td>
                                </tr>
                            </table>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Catatan:</strong> Ini adalah data read-only. Hubungi resepsionis untuk perubahan data.
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('pemilik.pets') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
