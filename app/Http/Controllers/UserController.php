<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Menampilkan semua data user dengan role
    public function index()
    {
        // Mengambil semua data user dengan relasi roles
        $users = User::with('roles')->get();
        
        return view('admin.user.index', compact('users'));
    }
}
