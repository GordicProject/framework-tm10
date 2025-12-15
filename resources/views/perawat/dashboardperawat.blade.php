@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Dashboard Perawat</h4>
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

                    <h4 class="mb-4">Menu Perawat</h4>
                    
                    <div class="row">
                        <!-- Data Pasien -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-paw fa-3x text-warning mb-2"></i>
                                    <h5 class="card-title">Data Pasien</h5>
                                    <p class="card-text">Lihat data pasien (hewan)</p>
                                    <a href="{{ route('perawat.pasien.index') }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-list"></i> Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Rekam Medis -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-medical fa-3x text-warning mb-2"></i>
                                    <h5 class="card-title">Rekam Medis</h5>
                                    <p class="card-text">Kelola rekam medis pasien</p>
                                    <a href="{{ route('perawat.rekam-medis.index') }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Profil -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-user fa-3x text-warning mb-2"></i>
                                    <h5 class="card-title">Profil</h5>
                                    <p class="card-text">Lihat dan edit profil</p>
                                    <a href="{{ route('perawat.profil.index') }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-person"></i> Profil
                                    </a>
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
