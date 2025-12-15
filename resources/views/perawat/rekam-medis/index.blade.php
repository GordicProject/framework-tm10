@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Rekam Medis</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('perawat.rekam-medis.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Rekam Medis
                        </a>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Cari rekam medis...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option>Semua Periode</option>
                                <option>Hari Ini</option>
                                <option>Minggu Ini</option>
                                <option>Bulan Ini</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-info">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Anamnesa</th>
                                    <th>Temuan Klinis</th>
                                    <th>Diagnosa</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekamMedis as $index => $rm)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ date('d/m/Y H:i', strtotime($rm->created_at)) }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($rm->anamnesa, 50) }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($rm->temuan_klinis, 50) }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($rm->diagnosa, 50) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('perawat.rekam-medis.show', $rm->idrekam_medis) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                            <a href="{{ route('perawat.rekam-medis.edit', $rm->idrekam_medis) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('perawat.rekam-medis.delete', $rm->idrekam_medis) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus rekam medis ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data rekam medis</td>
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
