<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\ReservasiDokter;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Hash;

class PemilikDashboardController extends Controller
{
    // Tampilkan data pet milik pemilik yang login
    public function myPets()
    {
        // Ambil idpemilik dari session user
        $userId = session('user_id');
        
        // Cari pemilik berdasarkan user_id
        $pemilik = Pemilik::where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        // Ambil semua pet milik pemilik ini
        $pets = Pet::where('idpemilik', $pemilik->idpemilik)->get();
        
        return view('pemilik.pets', compact('pets', 'pemilik'));
    }
    
    // Tampilkan detail pet
    public function showPet($id)
    {
        $userId = session('user_id');
        $pemilik = Pemilik::where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        // Pastikan pet adalah milik pemilik yang login
        $pet = Pet::where('idpet', $id)
                  ->where('idpemilik', $pemilik->idpemilik)
                  ->first();
        
        if (!$pet) {
            return redirect('/pemilik/pets')->with('error', 'Pet tidak ditemukan atau bukan milik Anda');
        }
        
        return view('pemilik.pet-detail', compact('pet', 'pemilik'));
    }
    
    // Tampilkan jadwal temu dokter
    public function jadwalTemuDokter()
    {
        $userId = session('user_id');
        $pemilik = Pemilik::where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        // Ambil semua pet milik pemilik
        $petIds = Pet::where('idpemilik', $pemilik->idpemilik)->pluck('idpet');
        
        // Ambil reservasi untuk pet-pet milik pemilik
        $reservasis = ReservasiDokter::with(['pet', 'roleUser.user'])
                                      ->whereIn('idpet', $petIds)
                                      ->orderBy('waktu_daftar', 'desc')
                                      ->get();
        
        return view('pemilik.jadwal-temu-dokter', compact('reservasis', 'pemilik'));
    }
    
    // Tampilkan rekam medis
    public function rekamMedis()
    {
        $userId = session('user_id');
        $pemilik = Pemilik::where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        // Ambil semua pet milik pemilik
        $petIds = Pet::where('idpemilik', $pemilik->idpemilik)->pluck('idpet');
        
        // Ambil rekam medis untuk pet-pet milik pemilik
        $rekamMedis = RekamMedis::with(['pet', 'reservasiDokter.pet', 'reservasiDokter.roleUser.user', 'dokterPemeriksa.user'])
                                 ->whereHas('reservasiDokter', function($query) use ($petIds) {
                                     $query->whereIn('idpet', $petIds);
                                 })
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        return view('pemilik.rekam-medis', compact('rekamMedis', 'pemilik'));
    }
    
    // Tampilkan profil pemilik
    public function profil()
    {
        $userId = session('user_id');
        $pemilik = Pemilik::with(['user', 'pets'])->where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        return view('pemilik.profil', compact('pemilik'));
    }
    
    // Edit profil pemilik
    public function editProfil()
    {
        $userId = session('user_id');
        $pemilik = Pemilik::with('user')->where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        return view('pemilik.edit-profil', compact('pemilik'));
    }
    
    // Update profil pemilik
    public function updateProfil(Request $request)
    {
        $userId = session('user_id');
        $pemilik = Pemilik::where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        $request->validate([
            'nama' => 'required|string|max:500',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
        ]);
        
        $pemilik->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_wa' => $request->no_wa,
        ]);
        
        return redirect()->route('pemilik.profil')
                         ->with('success', 'Profil berhasil diperbarui');
    }
    
    // Ubah password
    public function changePassword()
    {
        $userId = session('user_id');
        $pemilik = Pemilik::with('user')->where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        return view('pemilik.change-password', compact('pemilik'));
    }
    
    // Update password
    public function updatePassword(Request $request)
    {
        $userId = session('user_id');
        $pemilik = Pemilik::with('user')->where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return redirect('/home')->with('error', 'Data pemilik tidak ditemukan');
        }
        
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ]);
        
        // Cek password lama
        if (!Hash::check($request->password_lama, $pemilik->user->password)) {
            return back()->with('error', 'Password lama tidak sesuai');
        }
        
        // Update password
        $pemilik->user->update([
            'password' => Hash::make($request->password_baru)
        ]);
        
        return redirect()->route('pemilik.profil')
                         ->with('success', 'Password berhasil diubah');
    }
}
