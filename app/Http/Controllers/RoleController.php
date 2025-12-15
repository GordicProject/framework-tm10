<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    // Menampilkan semua data role
    public function index()
    {
        $roles = Role::all();
        
        return view('admin.role.index', compact('roles'));
    }
}
