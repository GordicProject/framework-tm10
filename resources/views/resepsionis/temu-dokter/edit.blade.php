@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Edit Reservasi Temu Dokter</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('resepsionis.temu-dokter.update', $temuDokter->idreservasi_dokter) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="idpet" class="form-label">Pasien (Pet) <span class="text-danger">*</span></label>
                                    <select class="form-select @error('idpet') is-invalid @enderror" 
                                            id="idpet" 
                                            name="idpet" 
                                            required>
                                        <option value="">-- Pilih Pasien --</option>
                                        @foreach($pets as $pet)
                                            <option value="{{ $pet->idpet }}" {{ old('idpet', $temuDokter->idpet) == $pet->idpet ? 'selected' : '' }}>
                                                {{ $pet->nama }} ({{ $pet->pemilik->nama ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idpet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="idrole_user" class="form-label">Dokter <span class="text-danger">*</span></label>
                                    <select class="form-select @error('idrole_user') is-invalid @enderror" 
                                            id="idrole_user" 
                                            name="idrole_user" 
                                            required>
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach($dokters as $dokter)
                                            <option value="{{ $dokter->idrole_user }}" {{ old('idrole_user', $temuDokter->idrole_user) == $dokter->idrole_user ? 'selected' : '' }}>
                                                {{ $dokter->user->nama ?? 'Dokter' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idrole_user')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="waktu_daftar" class="form-label">Waktu Temu <span class="text-danger">*</span></label>
                                    <input type="datetime-local" 
                                           class="form-control @error('waktu_daftar') is-invalid @enderror" 
                                           id="waktu_daftar" 
                                           name="waktu_daftar" 
                                           value="{{ old('waktu_daftar', date('Y-m-d\TH:i', strtotime($temuDokter->waktu_daftar))) }}" 
                                           required>
                                    @error('waktu_daftar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="no_urut" class="form-label">No. Urut</label>
                                    <input type="number" 
                                           class="form-control @error('no_urut') is-invalid @enderror" 
                                           id="no_urut" 
                                           name="no_urut" 
                                           value="{{ old('no_urut', $temuDokter->no_urut) }}">
                                    @error('no_urut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status">
                                        <option value="W" {{ old('status', $temuDokter->status) == 'W' ? 'selected' : '' }}>Waiting</option>
                                        <option value="A" {{ old('status', $temuDokter->status) == 'A' ? 'selected' : '' }}>Aktif</option>
                                        <option value="D" {{ old('status', $temuDokter->status) == 'D' ? 'selected' : '' }}>Done</option>
                                        <option value="C" {{ old('status', $temuDokter->status) == 'C' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('resepsionis.temu-dokter.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
