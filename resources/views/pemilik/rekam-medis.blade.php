@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Rekam Medis</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pet</th>
                                    <th>Dokter</th>
                                    <th>Keluhan</th>
                                    <th>Diagnosa</th>
                                    <th>Terapi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekamMedis as $index => $rm)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($rm->created_at)->format('d-m-Y') }}</td>
                                        <td>{{ $rm->reservasiDokter->pet->nama ?? '-' }}</td>
                                        <td>{{ $rm->dokterPemeriksa->user->nama ?? '-' }}</td>
                                        <td>{{ $rm->anamnesa ?? '-' }}</td>
                                        <td>{{ $rm->diagnosa ?? '-' }}</td>
                                        <td>{{ $rm->temuan_klinis ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada rekam medis</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('pemilik.dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
