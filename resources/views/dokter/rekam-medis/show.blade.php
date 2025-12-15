@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Detail Rekam Medis</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="text-success">Informasi Rekam Medis</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Tanggal</th>
                                    <td>: {{ $rekamMedis->created_at ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>ID Rekam Medis</th>
                                    <td>: {{ $rekamMedis->idrekam_medis }}</td>
                                </tr>
                                <tr>
                                    <th>ID Reservasi</th>
                                    <td>: {{ $rekamMedis->idreservasi_dokter ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-success mb-3">Detail Pemeriksaan</h5>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Anamnesa:</label>
                                <div class="p-3 bg-light rounded">
                                    {{ $rekamMedis->anamnesa ?? 'Belum ada data anamnesa' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Temuan Klinis:</label>
                                <div class="p-3 bg-light rounded">
                                    {{ $rekamMedis->temuan_klinis ?? 'Belum ada temuan klinis' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Diagnosa:</label>
                                <div class="p-3 bg-light rounded">
                                    {{ $rekamMedis->diagnosa ?? 'Belum ada diagnosa' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('dokter.rekam-medis.edit', $rekamMedis->idrekam_medis) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
