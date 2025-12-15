@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Jadwal Temu Dokter</h5>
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
                                    <th>No. Urut</th>
                                    <th>Waktu Daftar</th>
                                    <th>Nama Pet</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reservasis as $index => $reservasi)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $reservasi->no_urut }}</td>
                                        <td>{{ \Carbon\Carbon::parse($reservasi->waktu_daftar)->format('d-m-Y H:i') }}</td>
                                        <td>{{ $reservasi->pet->nama ?? '-' }}</td>
                                        <td>{{ $reservasi->roleUser->user->nama ?? '-' }}</td>
                                        <td>
                                            @if($reservasi->status == 'A')
                                                <span class="badge bg-success">Aktif</span>
                                            @elseif($reservasi->status == 'W')
                                                <span class="badge bg-warning">Waiting</span>
                                            @elseif($reservasi->status == 'D')
                                                <span class="badge bg-primary">Done</span>
                                            @elseif($reservasi->status == 'C')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $reservasi->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada jadwal temu dokter</td>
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
