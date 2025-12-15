@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Dashboard Pemilik</h4>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('welcome'))
                        <div class="alert alert-info alert-dismissible fade show">
                            <strong>Selamat datang, {{ session('user_name') }}!</strong><br>
                            Role: {{ session('user_role_name') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <h4 class="mb-3">Menu Pemilik</h4>
                    
                    <div class="row">
                        <!-- Profil & Pet -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-user fa-3x text-info mb-2"></i>
                                    <h5 class="card-title">Profil & Pet</h5>
                                    <p class="card-text">Lihat profil dan pet yang dimiliki</p>
                                    <a href="{{ route('pemilik.profil') }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Jadwal Temu Dokter -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-check fa-3x text-info mb-2"></i>
                                    <h5 class="card-title">Jadwal Temu Dokter</h5>
                                    <p class="card-text">Lihat jadwal reservasi temu dokter</p>
                                    <a href="{{ route('pemilik.jadwal-temu-dokter') }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Rekam Medis -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-medical fa-3x text-info mb-2"></i>
                                    <h5 class="card-title">Rekam Medis</h5>
                                    <p class="card-text">Lihat rekam medis pet Anda</p>
                                    <a href="{{ route('pemilik.rekam-medis') }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi</h5>
                                    <p class="mb-1"><strong>Nama:</strong> {{ session('user_name') }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ session('user_email') }}</p>
                                    <p class="mb-0"><strong>Role:</strong> {{ session('user_role_name') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection