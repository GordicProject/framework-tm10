@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Data Pasien</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-info">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pet</th>
                                    <th>Jenis Hewan</th>
                                    <th>Ras</th>
                                    <th>Nama Pemilik</th>
                                    <th>No. WA</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pasiens as $index => $pasien)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $pasien->nama }}</td>
                                        <td>{{ $pasien->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }}</td>
                                        <td>{{ $pasien->rasHewan->nama_ras ?? '-' }}</td>
                                        <td>{{ $pasien->pemilik->nama ?? '-' }}</td>
                                        <td>{{ $pasien->pemilik->no_wa ?? '-' }}</td>
                                        <td>{{ $pasien->jenis_kelamin }}</td>
                                        <td>{{ $pasien->tanggal_lahir }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('perawat.pasien.show', $pasien->idpet) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada data pasien</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="{{ url('/home') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
