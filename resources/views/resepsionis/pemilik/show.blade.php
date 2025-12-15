@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">Detail Pemilik</h5>
                </div>
                <div class="card-body">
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
                            <div class="mb-3">
                                <label class="fw-bold">No. WhatsApp:</label>
                                <p>{{ $pemilik->no_wa }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold">Email:</label>
                                <p>{{ $pemilik->user->email ?? '-' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Nama User:</label>
                                <p>{{ $pemilik->user->name ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('resepsionis.pemilik.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('resepsionis.pemilik.edit', $pemilik->idpemilik) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
