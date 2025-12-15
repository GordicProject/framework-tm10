@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Detail Pasien</h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-success mb-3">Informasi Pet</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Pet</th>
                                    <td>: {{ $pasien->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Hewan</th>
                                    <td>: {{ $pasien->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Ras</th>
                                    <td>: {{ $pasien->rasHewan->nama_ras ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>: {{ $pasien->jenis_kelamin }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>: {{ $pasien->tanggal_lahir }}</td>
                                </tr>
                                <tr>
                                    <th>Warna/Tanda</th>
                                    <td>: {{ $pasien->warna_tanda ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-success mb-3">Informasi Pemilik</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Pemilik</th>
                                    <td>: {{ $pasien->pemilik->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>: {{ $pasien->pemilik->alamat ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No. WhatsApp</th>
                                    <td>: {{ $pasien->pemilik->no_wa ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>: {{ $pasien->pemilik->user->email ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-success mb-3">Riwayat Rekam Medis</h5>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Riwayat rekam medis pasien akan ditampilkan di sini
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('dokter.pasien.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
