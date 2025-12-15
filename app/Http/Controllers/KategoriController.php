<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    // Menampilkan semua data kategori
    public function index()
    {
        $kategori = Kategori::all();
        
        return view('admin.kategori.index', compact('kategori'));
    }
}
