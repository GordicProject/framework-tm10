@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Rekam Medis</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('perawat.rekam-medis.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="dokter_pemeriksa" class="form-label">Dokter Pemeriksa <span class="text-danger">*</span></label>
                            <select class="form-select @error('dokter_pemeriksa') is-invalid @enderror" 
                                    id="dokter_pemeriksa" 
                                    name="dokter_pemeriksa"
                                    required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach($dokters as $dokter)
                                    <option value="{{ $dokter->idrole_user }}" {{ old('dokter_pemeriksa') == $dokter->idrole_user ? 'selected' : '' }}>
                                        {{ $dokter->user->nama ?? 'Dokter' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('dokter_pemeriksa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="idreservasi_dokter" class="form-label">Reservasi Pasien</label>
                            <select class="form-select @error('idreservasi_dokter') is-invalid @enderror" 
                                    id="idreservasi_dokter" 
                                    name="idreservasi_dokter">
                                <option value="">-- Pilih Reservasi (Opsional untuk walk-in) --</option>
                                @foreach($reservasi as $res)
                                    <option value="{{ $res->idreservasi_dokter }}" {{ old('idreservasi_dokter') == $res->idreservasi_dokter ? 'selected' : '' }}>
                                        #{{ $res->idreservasi_dokter }} - {{ $res->pet->nama ?? '-' }} ({{ $res->pet->pemilik->nama ?? '-' }}) - {{ date('d/m/Y H:i', strtotime($res->waktu_daftar)) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('idreservasi_dokter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pilih reservasi pasien atau kosongkan untuk pasien walk-in</small>
                        </div>

                        <div class="mb-3">
                            <label for="anamnesa" class="form-label">Anamnesa</label>
                            <textarea class="form-control @error('anamnesa') is-invalid @enderror" 
                                      id="anamnesa" 
                                      name="anamnesa" 
                                      rows="4">{{ old('anamnesa') }}</textarea>
                            @error('anamnesa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Keluhan pasien, riwayat penyakit</small>
                        </div>

                        <div class="mb-3">
                            <label for="temuan_klinis" class="form-label">Temuan Klinis</label>
                            <textarea class="form-control @error('temuan_klinis') is-invalid @enderror" 
                                      id="temuan_klinis" 
                                      name="temuan_klinis" 
                                      rows="4">{{ old('temuan_klinis') }}</textarea>
                            @error('temuan_klinis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Hasil pemeriksaan fisik, tanda vital</small>
                        </div>

                        <div class="mb-3">
                            <label for="diagnosa" class="form-label">Diagnosa</label>
                            <textarea class="form-control @error('diagnosa') is-invalid @enderror" 
                                      id="diagnosa" 
                                      name="diagnosa" 
                                      rows="4">{{ old('diagnosa') }}</textarea>
                            @error('diagnosa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Diagnosa penyakit atau kondisi pasien</small>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('perawat.rekam-medis.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
