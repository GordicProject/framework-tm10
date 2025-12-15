@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Detail Rekam Medis</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Tanggal</th>
                                    <td>: {{ date('d F Y H:i', strtotime($rekamMedis->created_at)) }}</td>
                                </tr>
                                <tr>
                                    <th>ID Rekam Medis</th>
                                    <td>: {{ $rekamMedis->idrekam_medis }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">ID Reservasi</th>
                                    <td>: {{ $rekamMedis->idreservasi_dokter }}</td>
                                </tr>
                                <tr>
                                    <th>Dokter Pemeriksa</th>
                                    <td>: {{ $rekamMedis->dokterPemeriksa->user->nama ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h5 class="text-info mb-3">Detail Pemeriksaan</h5>
                    
                    <div class="mb-3">
                        <label class="fw-bold">Anamnesa:</label>
                        <div class="p-3 bg-light rounded">
                            {{ $rekamMedis->anamnesa ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Temuan Klinis:</label>
                        <div class="p-3 bg-light rounded">
                            {{ $rekamMedis->temuan_klinis ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Diagnosa:</label>
                        <div class="p-3 bg-light rounded">
                            {{ $rekamMedis->diagnosa ?? '-' }}
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('perawat.rekam-medis.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('perawat.rekam-medis.edit', $rekamMedis->idrekam_medis) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
