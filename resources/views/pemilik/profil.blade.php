@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Profil Pemilik</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold">Nama:</label>
                                <p>{{ $pemilik->nama }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Alamat:</label>
                                <p>{{ $pemilik->alamat }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold">No. WhatsApp:</label>
                                <p>{{ $pemilik->no_wa }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Email:</label>
                                <p>{{ $pemilik->user->email ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('pemilik.dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('pemilik.profil.edit') }}" class="btn btn-info">
                            <i class="bi bi-pencil"></i> Edit Profil
                        </a>
                        <a href="{{ route('pemilik.change-password') }}" class="btn btn-warning">
                            <i class="bi bi-key"></i> Ubah Password
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Menu</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('pemilik.jadwal-temu-dokter') }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-calendar-check"></i> Jadwal Temu Dokter
                        </a>
                        <a href="{{ route('pemilik.rekam-medis') }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-file-medical"></i> Rekam Medis
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Pet yang Dimiliki</h5>
                </div>
                <div class="card-body">
                    @if($pemilik->pets->count() > 0)
                        <div class="list-group">
                            @foreach($pemilik->pets as $pet)
                                <div class="list-group-item">
                                    <h6 class="mb-1">{{ $pet->nama }}</h6>
                                    <small class="text-muted">
                                        {{ $pet->rasHewan->jenisHewan->nama_jenis ?? '-' }} - 
                                        {{ $pet->rasHewan->nama_ras ?? '-' }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Belum ada pet yang terdaftar</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
