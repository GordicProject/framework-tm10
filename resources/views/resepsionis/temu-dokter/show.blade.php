@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Detail Reservasi Temu Dokter</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">ID Reservasi</th>
                                    <td>: {{ $temuDokter->idreservasi_dokter }}</td>
                                </tr>
                                <tr>
                                    <th>No. Urut</th>
                                    <td>: {{ $temuDokter->no_urut ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Temu</th>
                                    <td>: {{ date('d F Y H:i', strtotime($temuDokter->waktu_daftar)) }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>: 
                                        @if($temuDokter->status == 'A')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($temuDokter->status == 'W')
                                            <span class="badge bg-warning">Waiting</span>
                                        @elseif($temuDokter->status == 'D')
                                            <span class="badge bg-info">Done</span>
                                        @elseif($temuDokter->status == 'C')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Pet</th>
                                    <td>: {{ $temuDokter->pet->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Pemilik</th>
                                    <td>: {{ $temuDokter->pet->pemilik->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No. WhatsApp</th>
                                    <td>: {{ $temuDokter->pet->pemilik->no_wa ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Dokter</th>
                                    <td>: {{ $temuDokter->roleUser->user->nama ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('resepsionis.temu-dokter.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('resepsionis.temu-dokter.edit', $temuDokter->idreservasi_dokter) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
