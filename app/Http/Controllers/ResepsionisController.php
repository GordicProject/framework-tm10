<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReservasiDokter;
use App\Models\Pet;
use App\Models\RoleUser;

class ResepsionisController extends Controller
{
    // ========== TEMU DOKTER ==========
    
    // Menampilkan daftar temu dokter
    public function indexTemuDokter()
    {
        $temuDokter = ReservasiDokter::with(['pet.pemilik', 'roleUser.user'])
                                    ->orderBy('waktu_daftar', 'desc')
                                    ->get();
        return view('resepsionis.temu-dokter.index', compact('temuDokter'));
    }
    
    // Menampilkan form create temu dokter
    public function createTemuDokter()
    {
        $pets = Pet::with('pemilik')->get();
        $dokters = RoleUser::join('role', 'role_user.idrole', '=', 'role.idrole')
                    ->where('role.nama_role', 'Dokter')
                    ->where('role_user.status', 1)
                    ->with(['user', 'role'])
                    ->select('role_user.*')
                    ->get();
        
        return view('resepsionis.temu-dokter.create', compact('pets', 'dokters'));
    }
    
    // Menyimpan temu dokter baru
    public function storeTemuDokter(Request $request)
    {
        $request->validate([
            'idpet' => 'required|exists:pet,idpet',
            'idrole_user' => 'required|exists:role_user,idrole_user',
            'waktu_daftar' => 'required|date',
            'no_urut' => 'nullable|integer',
            'status' => 'nullable|in:A,W,D,C'
        ]);
        
        ReservasiDokter::create([
            'idpet' => $request->idpet,
            'idrole_user' => $request->idrole_user,
            'waktu_daftar' => $request->waktu_daftar,
            'no_urut' => $request->no_urut,
            'status' => $request->status ?? 'W' // Default: Waiting
        ]);
        
        return redirect()->route('resepsionis.temu-dokter.index')
                        ->with('success', 'Reservasi temu dokter berhasil dibuat');
    }
    
    // Menampilkan detail temu dokter
    public function showTemuDokter($id)
    {
        $temuDokter = ReservasiDokter::with(['pet.pemilik', 'roleUser.user'])->findOrFail($id);
        return view('resepsionis.temu-dokter.show', compact('temuDokter'));
    }
    
    // Menampilkan form edit temu dokter
    public function editTemuDokter($id)
    {
        $temuDokter = ReservasiDokter::findOrFail($id);
        $pets = Pet::with('pemilik')->get();
        $dokters = RoleUser::join('role', 'role_user.idrole', '=', 'role.idrole')
                    ->where('role.nama_role', 'Dokter')
                    ->where('role_user.status', 1)
                    ->with(['user', 'role'])
                    ->select('role_user.*')
                    ->get();
        
        return view('resepsionis.temu-dokter.edit', compact('temuDokter', 'pets', 'dokters'));
    }
    
    // Update temu dokter
    public function updateTemuDokter(Request $request, $id)
    {
        $request->validate([
            'idpet' => 'required|exists:pet,idpet',
            'idrole_user' => 'required|exists:role_user,idrole_user',
            'waktu_daftar' => 'required|date',
            'no_urut' => 'nullable|integer',
            'status' => 'nullable|in:A,W,D,C'
        ]);
        
        $temuDokter = ReservasiDokter::findOrFail($id);
        $temuDokter->update($request->all());
        
        return redirect()->route('resepsionis.temu-dokter.index')
                        ->with('success', 'Reservasi temu dokter berhasil diupdate');
    }
    
    // Delete temu dokter
    public function deleteTemuDokter($id)
    {
        $temuDokter = ReservasiDokter::findOrFail($id);
        $temuDokter->delete();
        
        return redirect()->route('resepsionis.temu-dokter.index')
                        ->with('success', 'Reservasi temu dokter berhasil dihapus');
    }
}
