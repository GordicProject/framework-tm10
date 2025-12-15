<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisHewan;

class JenisHewanController extends Controller
{
    // Menampilkan semua data jenis hewan
    public function index()
    {
        // Metode 1: Mengambil semua data
        $jenisHewan = JenisHewan::all();
        
        // Metode 2: Mengambil dengan select kolom tertentu (alternatif)
        // $jenisHewan = JenisHewan::select('id', 'nama_jenis_hewan', 'deskripsi')->get();
        
        // Metode 3: Mengambil data dengan where (alternatif)
        // $jenisHewan = JenisHewan::where('nama_jenis_hewan', '!=', '')->get();
        
        // Metode 4: Mengambil data dengan ordering (alternatif)
        // $jenisHewan = JenisHewan::orderBy('nama_jenis_hewan', 'asc')->get();
        
        return view('admin.jenis-hewan.jenishewan', compact('jenisHewan'));
    }
    
    // Menampilkan form tambah jenis hewan
    public function create()
    {
        return view('admin.jenis-hewan.create');
    }
    
    // Menyimpan data jenis hewan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis_hewan' => 'required|string|max:255'
        ]);
        
        JenisHewan::create($request->all());
        
        // Alternatif: Menggunakan metode manual
        // $jenisHewan = new JenisHewan();
        // $jenisHewan->nama_jenis = $request->nama_jenis;
        // $jenisHewan->deskripsi = $request->deskripsi;
        // $jenisHewan->save();
        
        return redirect()->route('jenis-hewan.index')
            ->with('success', 'Jenis hewan berhasil ditambahkan');
    }
    
    // Menampilkan detail jenis hewan
    public function show($id)
    {
        // Metode find dengan error handling
        $jenisHewan = JenisHewan::findOrFail($id);
        
        // Alternatif: Menggunakan where
        // $jenisHewan = JenisHewan::where('id', $id)->firstOrFail();
        
        return view('admin.jenis-hewan.show', compact('jenisHewan'));
    }
    
    // Menampilkan form edit jenis hewan
    public function edit($id)
    {
        $jenisHewan = JenisHewan::findOrFail($id);
        return view('admin.jenis-hewan.edit', compact('jenisHewan'));
    }
    
    // Update data jenis hewan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis_hewan' => 'required|string|max:255'
        ]);
        
        $jenisHewan = JenisHewan::findOrFail($id);
        $jenisHewan->update($request->all());
        
        // Alternatif: Update manual
        // $jenisHewan->nama_jenis = $request->nama_jenis;
        // $jenisHewan->deskripsi = $request->deskripsi;
        // $jenisHewan->save();
        
        return redirect()->route('jenis-hewan.index')
            ->with('success', 'Jenis hewan berhasil diupdate');
    }
    
    // Hapus data jenis hewan
    public function destroy($id)
    {
        $jenisHewan = JenisHewan::findOrFail($id);
        $jenisHewan->delete();
        
        // Alternatif: Delete langsung dengan query
        // JenisHewan::where('id', $id)->delete();
        // JenisHewan::destroy($id);
        
        return redirect()->route('jenis-hewan.index')
            ->with('success', 'Jenis hewan berhasil dihapus');
    }
}
