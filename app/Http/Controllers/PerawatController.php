<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\RekamMedis;
use App\Models\User;
use App\Models\RoleUser;
use Illuminate\Support\Facades\Hash;

class PerawatController extends Controller
{
    // Menampilkan data pasien
    public function dataPasien()
    {
        $pasiens = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->get();
        return view('perawat.pasien.index', compact('pasiens'));
    }
    
    // Menampilkan detail pasien
    public function showPasien($id)
    {
        $pasien = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->findOrFail($id);
        return view('perawat.pasien.show', compact('pasien'));
    }
    
    // Menampilkan rekam medis
    public function rekamMedis()
    {
        $rekamMedis = RekamMedis::with(['reservasiDokter', 'dokterPemeriksa'])
                                ->orderBy('created_at', 'desc')
                                ->get();
        return view('perawat.rekam-medis.index', compact('rekamMedis'));
    }
    
    // Menampilkan detail rekam medis
    public function showRekamMedis($id)
    {
        $rekamMedis = RekamMedis::with(['reservasiDokter', 'dokterPemeriksa'])->findOrFail($id);
        return view('perawat.rekam-medis.show', compact('rekamMedis'));
    }
    
    // Menampilkan form create rekam medis
    public function createRekamMedis()
    {
        // Get list of active doctors - menggunakan join untuk filter lebih ketat
        $dokters = RoleUser::join('role', 'role_user.idrole', '=', 'role.idrole')
                    ->where('role.nama_role', 'Dokter')
                    ->where('role_user.status', 1)
                    ->with(['user', 'role'])
                    ->select('role_user.*')
                    ->get();
        
        // Get list of reservations (optional)
        $reservasi = \App\Models\ReservasiDokter::with(['pet', 'pet.pemilik'])
                    ->orderBy('waktu_daftar', 'desc')
                    ->get();
        
        return view('perawat.rekam-medis.create', compact('dokters', 'reservasi'));
    }
    
    // Menyimpan rekam medis baru
    public function storeRekamMedis(Request $request)
    {
        $request->validate([
            'anamnesa' => 'nullable|string',
            'temuan_klinis' => 'nullable|string',
            'diagnosa' => 'nullable|string',
            'dokter_pemeriksa' => 'required|exists:role_user,idrole_user',
            'idreservasi_dokter' => 'nullable|exists:temu_dokter,idreservasi_dokter'
        ]);
        
        try {
            RekamMedis::create([
                'anamnesa' => $request->anamnesa,
                'temuan_klinis' => $request->temuan_klinis,
                'diagnosa' => $request->diagnosa,
                'dokter_pemeriksa' => $request->dokter_pemeriksa,
                'idreservasi_dokter' => $request->idreservasi_dokter
            ]);
            
            return redirect()->route('perawat.rekam-medis.index')
                            ->with('success', 'Rekam medis berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan: ' . $e->getMessage()]);
        }
    }
    
    // Menampilkan form edit rekam medis
    public function editRekamMedis($id)
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        return view('perawat.rekam-medis.edit', compact('rekamMedis'));
    }
    
    // Update rekam medis
    public function updateRekamMedis(Request $request, $id)
    {
        $request->validate([
            'anamnesa' => 'nullable|string',
            'temuan_klinis' => 'nullable|string',
            'diagnosa' => 'nullable|string'
        ]);
        
        $rekamMedis = RekamMedis::findOrFail($id);
        $rekamMedis->update($request->all());
        
        return redirect()->route('perawat.rekam-medis.index')
                        ->with('success', 'Rekam medis berhasil diupdate');
    }
    
    // Delete rekam medis
    public function deleteRekamMedis($id)
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        $rekamMedis->delete();
        
        return redirect()->route('perawat.rekam-medis.index')
                        ->with('success', 'Rekam medis berhasil dihapus');
    }
    
    // Menampilkan profil perawat
    public function profil()
    {
        $userId = session('user_id');
        $user = User::findOrFail($userId);
        $roleUser = RoleUser::where('iduser', $userId)->first();
        
        return view('perawat.profil.index', compact('user', 'roleUser'));
    }
    
    // Menampilkan form edit profil
    public function editProfil()
    {
        $userId = session('user_id');
        $user = User::findOrFail($userId);
        
        return view('perawat.profil.edit', compact('user'));
    }
    
    // Update profil perawat
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:500',
            'email' => 'required|email|max:200|unique:user,email,' . session('user_id') . ',iduser'
        ]);
        
        $userId = session('user_id');
        $user = User::findOrFail($userId);
        
        $user->update([
            'nama' => $request->nama,
            'email' => $request->email
        ]);
        
        // Update session
        session(['user_name' => $user->nama, 'user_email' => $user->email]);
        
        return redirect()->route('perawat.profil.index')
                        ->with('success', 'Profil berhasil diupdate');
    }
    
    // Menampilkan form ubah password
    public function changePassword()
    {
        return view('perawat.profil.change-password');
    }
    
    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);
        
        $userId = session('user_id');
        $user = User::findOrFail($userId);
        
        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        return redirect()->route('perawat.profil.index')
                        ->with('success', 'Password berhasil diubah');
    }
}
