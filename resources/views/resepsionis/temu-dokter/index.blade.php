@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Temu Dokter / Reservasi</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('resepsionis.temu-dokter.create') }}" class="btn btn-warning">
                            <i class="fas fa-plus"></i> Tambah Reservasi
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>No. Urut</th>
                                    <th>Waktu Daftar</th>
                                    <th>Nama Pet</th>
                                    <th>Pemilik</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($temuDokter as $index => $temu)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $temu->no_urut ?? '-' }}</td>
                                        <td>{{ date('d/m/Y H:i', strtotime($temu->waktu_daftar)) }}</td>
                                        <td>{{ $temu->pet->nama ?? '-' }}</td>
                                        <td>{{ $temu->pet->pemilik->nama ?? '-' }}</td>
                                        <td>{{ $temu->roleUser->user->nama ?? '-' }}</td>
                                        <td>
                                            @if($temu->status == 'A')
                                                <span class="badge bg-success">Aktif</span>
                                            @elseif($temu->status == 'W')
                                                <span class="badge bg-warning">Waiting</span>
                                            @elseif($temu->status == 'D')
                                                <span class="badge bg-info">Done</span>
                                            @elseif($temu->status == 'C')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('resepsionis.temu-dokter.show', $temu->idreservasi_dokter) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('resepsionis.temu-dokter.edit', $temu->idreservasi_dokter) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('resepsionis.temu-dokter.delete', $temu->idreservasi_dokter) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data reservasi</td>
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
