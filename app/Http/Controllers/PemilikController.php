<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemilik;
use App\Models\User;

class PemilikController extends Controller
{
    // Menampilkan semua data pemilik
    public function index()
    {
        // Mengambil semua data pemilik dengan relasi user
        $pemilik = Pemilik::with('user')->get();
        
        // Detect apakah akses dari admin atau resepsionis
        $view = request()->is('resepsionis/*') ? 'resepsionis.pemilik.index' : 'admin.pemilik.index';
        
        return view($view, compact('pemilik'));
    }
    
    // Menampilkan form tambah pemilik
    public function create()
    {
        // Mengambil semua user untuk dropdown
        $users = User::all();
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pemilik.create' : 'pemilik.create';
        
        return view($view, compact('users'));
    }
    
    // Menyimpan data pemilik baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:500',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'iduser' => 'required|exists:user,iduser'
        ]);
        
        Pemilik::create($request->all());
        
        $route = request()->is('resepsionis/*') ? 'resepsionis.pemilik.index' : 'pemilik.index';
        
        return redirect()->route($route)
            ->with('success', 'Pemilik berhasil ditambahkan');
    }
    
    // Menampilkan detail pemilik
    public function show($id)
    {
        $pemilik = Pemilik::with('user')->findOrFail($id);
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pemilik.show' : 'pemilik.show';
        
        return view($view, compact('pemilik'));
    }
    
    // Menampilkan form edit pemilik
    public function edit($id)
    {
        $pemilik = Pemilik::findOrFail($id);
        $users = User::all();
        
        $view = request()->is('resepsionis/*') ? 'resepsionis.pemilik.edit' : 'pemilik.edit';
        
        return view($view, compact('pemilik', 'users'));
    }
    
    // Update data pemilik
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:500',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'iduser' => 'required|exists:user,iduser'
        ]);
        
        $pemilik = Pemilik::findOrFail($id);
        $pemilik->update($request->all());
        
        $route = request()->is('resepsionis/*') ? 'resepsionis.pemilik.index' : 'pemilik.index';
        
        return redirect()->route($route)
            ->with('success', 'Pemilik berhasil diupdate');
    }
    
    // Hapus data pemilik
    public function destroy($id)
    {
        $pemilik = Pemilik::findOrFail($id);
        $pemilik->delete();
        
        $route = request()->is('resepsionis/*') ? 'resepsionis.pemilik.index' : 'pemilik.index';
        
        return redirect()->route($route)
            ->with('success', 'Pemilik berhasil dihapus');
    }
}