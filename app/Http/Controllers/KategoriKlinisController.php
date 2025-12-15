<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriKlinis;

class KategoriKlinisController extends Controller
{
    // Menampilkan semua data kategori klinis
    public function index()
    {
        $kategoriKlinis = KategoriKlinis::all();
        
        return view('admin.kategori-klinis.index', compact('kategoriKlinis'));
    }
}
