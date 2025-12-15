<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userRole = strtolower(session('user_role_name'));
        
        // Redirect ke dashboard sesuai role
        switch ($userRole) {
            case 'administrator':
                return redirect()->route('admin.dashboard');
            case 'dokter':
                return redirect()->route('dokter.dashboard');
            case 'perawat':
                return redirect()->route('perawat.dashboard');
            case 'resepsionis':
                return redirect()->route('resepsionis.dashboard');
            case 'pemilik':
                return redirect()->route('pemilik.dashboard');
            default:
                return view('home');
        }
    }
}
