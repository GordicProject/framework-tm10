<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\RasHewan;

class PetController extends Controller
{
    // Menampilkan semua data pet
    public function index()
    {
        $pets = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->get();
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pet.index' : 'admin.pet.index';
        
        return view($view, compact('pets'));
    }
    
    // Menampilkan form tambah pet
    public function create()
    {
        $pemiliks = Pemilik::all();
        $rasHewans = RasHewan::with('jenisHewan')->get();
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pet.create' : 'pet.create';
        
        return view($view, compact('pemiliks', 'rasHewans'));
    }
    
    // Menyimpan data pet baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:500',
            'jenis_kelamin' => 'required|in:m,f',
            'tanggal_lahir' => 'required|date',
            'idpemilik' => 'required|exists:pemilik,idpemilik',
            'idras_hewan' => 'required|exists:ras_hewan,idras_hewan'
        ]);
        
        Pet::create($request->all());
        
        $route = request()->is('resepsionis/*') ? 'resepsionis.pet.index' : 'pet.index';
        
        return redirect()->route($route)
            ->with('success', 'Pet berhasil ditambahkan');
    }
    
    // Menampilkan detail pet
    public function show($id)
    {
        $pet = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->findOrFail($id);
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pet.show' : 'pet.show';
        
        return view($view, compact('pet'));
    }
    
    // Menampilkan form edit pet
    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        $pemiliks = Pemilik::all();
        $rasHewans = RasHewan::with('jenisHewan')->get();
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pet.edit' : 'pet.edit';
        
        return view($view, compact('pet', 'pemiliks', 'rasHewans'));
    }
    
    // Update data pet
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:500',
            'jenis_kelamin' => 'required|in:m,f',
            'tanggal_lahir' => 'required|date',
            'idpemilik' => 'required|exists:pemilik,idpemilik',
            'idras_hewan' => 'required|exists:ras_hewan,idras_hewan'
        ]);
        
        $pet = Pet::findOrFail($id);
        $pet->update($request->all());
        
        $route = request()->is('resepsionis/*') ? 'resepsionis.pet.index' : 'pet.index';
        
        return redirect()->route($route)
            ->with('success', 'Pet berhasil diupdate');
    }
    
    // Hapus data pet
    public function destroy($id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();
        
        $route = request()->is('resepsionis/*') ? 'resepsionis.pet.index' : 'pet.index';
        
        return redirect()->route($route)
            ->with('success', 'Pet berhasil dihapus');
    }
}
