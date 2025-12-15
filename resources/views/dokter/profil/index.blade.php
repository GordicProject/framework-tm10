@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Profil Dokter</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-4 text-center">
                            <img src="https://ui-avatars.com/api/?name={{ session('user_name') }}&size=150&background=28a745&color=fff" 
                                 class="rounded-circle mb-3" alt="Avatar">
                            <h5>{{ session('user_name') }}</h5>
                            <p class="text-muted">{{ session('user_role_name') }}</p>
                        </div>
                        <div class="col-md-8">
                            <h5 class="mb-3">Informasi Pribadi</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Nama Lengkap</th>
                                    <td>: {{ $user->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>: {{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Role</th>
                                    <td>: <span class="badge bg-success">{{ session('user_role_name') }}</span></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>: 
                                        @if($roleUser && $roleUser->status == 1)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Bergabung Sejak</th>
                                    <td>: {{ date('d F Y', strtotime($user->created_at ?? now())) }}</td>
                                </tr>
                            </table>

                            <div class="mt-3">
                                <a href="{{ route('dokter.profil.edit') }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Profil
                                </a>
                                <a href="{{ route('dokter.profil.change-password') }}" class="btn btn-warning">
                                    <i class="fas fa-key"></i> Ubah Password
                                </a>
                            </div>
                        </div>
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
