@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">Detail Pet</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold">Nama Pet:</label>
                                <p>{{ $pet->nama }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Jenis Hewan:</label>
                                <p>{{ $pet->rasHewan->jenisHewan->nama_jenis ?? '-' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Ras Hewan:</label>
                                <p>{{ $pet->rasHewan->nama_ras ?? '-' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Jenis Kelamin:</label>
                                <p>{{ $pet->jenis_kelamin == 'm' ? 'Jantan' : 'Betina' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold">Tanggal Lahir:</label>
                                <p>{{ \Carbon\Carbon::parse($pet->tanggal_lahir)->format('d-m-Y') }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Umur:</label>
                                <p>{{ \Carbon\Carbon::parse($pet->tanggal_lahir)->age }} tahun</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Nama Pemilik:</label>
                                <p>{{ $pet->pemilik->nama ?? '-' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">No. WA Pemilik:</label>
                                <p>{{ $pet->pemilik->no_wa ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('resepsionis.pet.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('resepsionis.pet.edit', $pet->idpet) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
