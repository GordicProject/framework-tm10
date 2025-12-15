@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Dashboard Resepsionis</h4>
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

                    <h4 class="mb-4">Menu Resepsionis</h4>
                    
                    <div class="row">
                        <!-- Pemilik -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-danger">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x text-danger mb-2"></i>
                                    <h5 class="card-title">Pemilik</h5>
                                    <p class="card-text">Kelola data pemilik hewan</p>
                                    <a href="{{ route('resepsionis.pemilik.index') }}" class="btn btn-danger btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Hewan Peliharaan -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-danger">
                                <div class="card-body text-center">
                                    <i class="fas fa-paw fa-3x text-danger mb-2"></i>
                                    <h5 class="card-title">Hewan Peliharaan</h5>
                                    <p class="card-text">Kelola data hewan peliharaan</p>
                                    <a href="{{ route('resepsionis.pet.index') }}" class="btn btn-danger btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Temu Dokter -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-danger">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-check fa-3x text-danger mb-2"></i>
                                    <h5 class="card-title">Temu Dokter</h5>
                                    <p class="card-text">Kelola reservasi temu dokter</p>
                                    <a href="{{ route('resepsionis.temu-dokter.index') }}" class="btn btn-danger btn-sm">
                                        <i class="bi bi-list"></i> Kelola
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
