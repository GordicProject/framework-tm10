@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Data Kode Tindakan Terapi</h4>
                    <a href="{{ route('kode-tindakan-terapi.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Tambah Tindakan Terapi
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($kodeTindakanTerapi->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="10%">Kode</th>
                                        <th>Deskripsi Tindakan/Terapi</th>
                                        <th>Kategori</th>
                                        <th>Kategori Klinis</th>
                                        <th width="15%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kodeTindakanTerapi as $index => $ktt)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $ktt->kode }}</td>
                                            <td>{{ $ktt->deskripsi_tindakan_terapi }}</td>
                                            <td>{{ $ktt->kategori->nama_kategori ?? '-' }}</td>
                                            <td>{{ $ktt->kategoriKlinis->nama_kategori_klinis ?? '-' }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('kode-tindakan-terapi.edit', $ktt->idkode_tindakan_terapi) }}" 
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('kode-tindakan-terapi.destroy', $ktt->idkode_tindakan_terapi) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> Belum ada data kode tindakan terapi.
                        </div>
                    @endif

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
