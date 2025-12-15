@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Rekam Medis Pasien</h4>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="Cari nama pet atau pemilik...">
                            </div>
                            <div class="col-md-3">
                                <select class="form-control">
                                    <option value="">Semua Periode</option>
                                    <option>Hari Ini</option>
                                    <option>Minggu Ini</option>
                                    <option>Bulan Ini</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="table-success">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Tanggal</th>
                                    <th>Anamnesa</th>
                                    <th>Temuan Klinis</th>
                                    <th>Diagnosa</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($rekamMedis->count() > 0)
                                    @foreach($rekamMedis as $index => $rm)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $rm->created_at ?? '-' }}</td>
                                            <td>{{ $rm->anamnesa ?? '-' }}</td>
                                            <td>{{ $rm->temuan_klinis ?? '-' }}</td>
                                            <td>{{ $rm->diagnosa ?? '-' }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('dokter.rekam-medis.show', $rm->idrekam_medis) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                <a href="{{ route('dokter.rekam-medis.edit', $rm->idrekam_medis) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada rekam medis</td>
                                    </tr>
                                @endif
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
