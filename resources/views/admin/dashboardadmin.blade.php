@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Dashboard Administrator</h4>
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

                    <h4 class="mb-4">Menu Administrator</h4>
                    
                    <div class="row">
                        <!-- Jenis Hewan -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-paw fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Jenis Hewan</h5>
                                    <p class="card-text">Kelola data jenis hewan</p>
                                    <a href="{{ route('jenis-hewan.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Ras Hewan -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-dog fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Ras Hewan</h5>
                                    <p class="card-text">Kelola data ras hewan</p>
                                    <a href="{{ route('ras-hewan.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pemilik -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Pemilik</h5>
                                    <p class="card-text">Kelola data pemilik hewan</p>
                                    <a href="{{ route('pemilik.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pet -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-cat fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Hewan Peliharaan</h5>
                                    <p class="card-text">Kelola data hewan peliharaan</p>
                                    <a href="{{ route('pet.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-tags fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Kategori</h5>
                                    <p class="card-text">Kelola data kategori</p>
                                    <a href="{{ route('kategori.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori Klinis -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-medical fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Kategori Klinis</h5>
                                    <p class="card-text">Kelola data kategori klinis</p>
                                    <a href="{{ route('kategori-klinis.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kode Tindakan Terapi -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-medkit fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Kode Tindakan Terapi</h5>
                                    <p class="card-text">Kelola kode tindakan terapi</p>
                                    <a href="{{ route('kode-tindakan-terapi.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-tag fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">Role</h5>
                                    <p class="card-text">Kelola data role</p>
                                    <a href="{{ route('role.index') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-list"></i> Kelola
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- User -->
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-cog fa-3x text-primary mb-2"></i>
                                    <h5 class="card-title">User</h5>
                                    <p class="card-text">Kelola data user</p>
                                    <a href="{{ route('user.index') }}" class="btn btn-primary btn-sm">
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
