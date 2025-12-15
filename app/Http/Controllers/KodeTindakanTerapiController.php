<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KodeTindakanTerapi;

class KodeTindakanTerapiController extends Controller
{
    // Menampilkan semua data kode tindakan terapi
    public function index()
    {
        // Mengambil semua data dengan relasi kategori dan kategori klinis
        $kodeTindakanTerapi = KodeTindakanTerapi::with(['kategori', 'kategoriKlinis'])->get();
        
        return view('admin.kode-tindakan-terapi.index', compact('kodeTindakanTerapi'));
    }
}
