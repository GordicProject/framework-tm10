<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RasHewan;
use App\Models\JenisHewan;

class RasHewanController extends Controller
{
    // Menampilkan semua data ras hewan
    public function index()
    {
        // Mengambil semua data ras hewan dengan relasi jenis hewan
        $rasHewan = RasHewan::with('jenisHewan')->get();
        
        return view('admin.ras-hewan.index', compact('rasHewan'));
    }
    
    // Menampilkan form tambah ras hewan
    public function create()
    {
        $jenisHewan = JenisHewan::all();
        return view('admin.ras-hewan.create', compact('jenisHewan'));
    }
    
    // Menyimpan data ras hewan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_ras' => 'required|string|max:255',
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan'
        ]);
        
        RasHewan::create($request->all());
        
        return redirect()->route('ras-hewan.index')
            ->with('success', 'Ras hewan berhasil ditambahkan');
    }
    
    // Menampilkan detail ras hewan
    public function show($id)
    {
        $rasHewan = RasHewan::with('jenisHewan')->findOrFail($id);
        return view('admin.ras-hewan.show', compact('rasHewan'));
    }
    
    // Menampilkan form edit ras hewan
    public function edit($id)
    {
        $rasHewan = RasHewan::findOrFail($id);
        $jenisHewan = JenisHewan::all();
        return view('admin.ras-hewan.edit', compact('rasHewan', 'jenisHewan'));
    }
    
    // Update data ras hewan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ras' => 'required|string|max:255',
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan'
        ]);
        
        $rasHewan = RasHewan::findOrFail($id);
        $rasHewan->update($request->all());
        
        return redirect()->route('ras-hewan.index')
            ->with('success', 'Ras hewan berhasil diupdate');
    }
    
    // Hapus data ras hewan
    public function destroy($id)
    {
        $rasHewan = RasHewan::findOrFail($id);
        $rasHewan->delete();
        
        return redirect()->route('ras-hewan.index')
            ->with('success', 'Ras hewan berhasil dihapus');
    }
}
