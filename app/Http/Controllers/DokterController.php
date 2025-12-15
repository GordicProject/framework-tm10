<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\RekamMedis;
use App\Models\User;
use App\Models\RoleUser;
use Illuminate\Support\Facades\Hash;

class DokterController extends Controller
{
    // Menampilkan data pasien
    public function dataPasien()
    {
        $pasiens = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->get();
        return view('dokter.pasien.index', compact('pasiens'));
    }
    
    // Menampilkan detail pasien
    public function showPasien($id)
    {
        $pasien = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->findOrFail($id);
        return view('dokter.pasien.show', compact('pasien'));
    }
    
    // Menampilkan rekam medis
    public function rekamMedis()
    {
        $rekamMedis = RekamMedis::with(['reservasiDokter', 'dokterPemeriksa'])
                                ->orderBy('created_at', 'desc')
                                ->get();
        return view('dokter.rekam-medis.index', compact('rekamMedis'));
    }
    
    // Menampilkan detail rekam medis
    public function showRekamMedis($id)
    {
        $rekamMedis = RekamMedis::with(['reservasiDokter', 'dokterPemeriksa'])->findOrFail($id);
        return view('dokter.rekam-medis.show', compact('rekamMedis'));
    }
    
    // Menampilkan form edit rekam medis
    public function editRekamMedis($id)
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        return view('dokter.rekam-medis.edit', compact('rekamMedis'));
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
        
        return redirect()->route('dokter.rekam-medis.index')
                        ->with('success', 'Rekam medis berhasil diupdate');
    }
    
    // Menampilkan profil dokter
    public function profil()
    {
        $userId = session('user_id');
        $user = User::findOrFail($userId);
        $roleUser = RoleUser::where('iduser', $userId)->first();
        
        return view('dokter.profil.index', compact('user', 'roleUser'));
    }
    
    // Menampilkan form edit profil
    public function editProfil()
    {
        $userId = session('user_id');
        $user = User::findOrFail($userId);
        
        return view('dokter.profil.edit', compact('user'));
    }
    
    // Update profil dokter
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
        
        return redirect()->route('dokter.profil.index')
                        ->with('success', 'Profil berhasil diupdate');
    }
    
    // Menampilkan form ubah password
    public function changePassword()
    {
        return view('dokter.profil.change-password');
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
        
        return redirect()->route('dokter.profil.index')
                        ->with('success', 'Password berhasil diubah');
    }
}
