<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\JenisHewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\RasHewanController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KategoriKlinisController;
use App\Http\Controllers\KodeTindakanTerapiController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PemilikDashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PerawatController;
use App\Http\Controllers\ResepsionisController;

Auth::routes();

// RSHP Routes - Public
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/layanan', [SiteController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [SiteController::class, 'kontak'])->name('kontak');
Route::get('/struktur-organisasi', [SiteController::class, 'strukturOrganisasi'])->name('struktur-organisasi');

// Routes with Auth Middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

// Admin Routes - Hanya untuk role Administrator
Route::middleware(['auth', 'administrator'])->group(function () {
    // Redirect old URL to new URL
    Route::get('/admin/dashboard', function() {
        return redirect('/admin/dashboardadmin');
    });
    
    Route::get('/admin/dashboardadmin', function() {
        return view('admin.dashboardadmin');
    })->name('admin.dashboard');
    
    // Jenis Hewan
    Route::get('/admin/jenis-hewan', [JenisHewanController::class, 'index'])->name('jenis-hewan.index');
    Route::get('/admin/jenis-hewan/create', [JenisHewanController::class, 'create'])->name('jenis-hewan.create');
    Route::post('/admin/jenis-hewan', [JenisHewanController::class, 'store'])->name('jenis-hewan.store');
    Route::get('/admin/jenis-hewan/{id}', [JenisHewanController::class, 'show'])->name('jenis-hewan.show');
    Route::get('/admin/jenis-hewan/{id}/edit', [JenisHewanController::class, 'edit'])->name('jenis-hewan.edit');
    Route::put('/admin/jenis-hewan/{id}', [JenisHewanController::class, 'update'])->name('jenis-hewan.update');
    Route::delete('/admin/jenis-hewan/{id}', [JenisHewanController::class, 'destroy'])->name('jenis-hewan.destroy');

    // Pemilik
    Route::get('/admin/pemilik', [PemilikController::class, 'index'])->name('pemilik.index');
    Route::get('/admin/pemilik/create', [PemilikController::class, 'create'])->name('pemilik.create');
    Route::post('/admin/pemilik', [PemilikController::class, 'store'])->name('pemilik.store');
    Route::get('/admin/pemilik/{id}', [PemilikController::class, 'show'])->name('pemilik.show');
    Route::get('/admin/pemilik/{id}/edit', [PemilikController::class, 'edit'])->name('pemilik.edit');
    Route::put('/admin/pemilik/{id}', [PemilikController::class, 'update'])->name('pemilik.update');
    Route::delete('/admin/pemilik/{id}', [PemilikController::class, 'destroy'])->name('pemilik.destroy');

    // Ras Hewan
    Route::get('/admin/ras-hewan', [RasHewanController::class, 'index'])->name('ras-hewan.index');
    Route::get('/admin/ras-hewan/create', [RasHewanController::class, 'create'])->name('ras-hewan.create');
    Route::post('/admin/ras-hewan', [RasHewanController::class, 'store'])->name('ras-hewan.store');
    Route::get('/admin/ras-hewan/{id}', [RasHewanController::class, 'show'])->name('ras-hewan.show');
    Route::get('/admin/ras-hewan/{id}/edit', [RasHewanController::class, 'edit'])->name('ras-hewan.edit');
    Route::put('/admin/ras-hewan/{id}', [RasHewanController::class, 'update'])->name('ras-hewan.update');
    Route::delete('/admin/ras-hewan/{id}', [RasHewanController::class, 'destroy'])->name('ras-hewan.destroy');

    // Pet (Hewan Peliharaan)
    Route::get('/admin/pet', [PetController::class, 'index'])->name('pet.index');
    Route::get('/admin/pet/create', [PetController::class, 'create'])->name('pet.create');
    Route::post('/admin/pet', [PetController::class, 'store'])->name('pet.store');
    Route::get('/admin/pet/{id}', [PetController::class, 'show'])->name('pet.show');
    Route::get('/admin/pet/{id}/edit', [PetController::class, 'edit'])->name('pet.edit');
    Route::put('/admin/pet/{id}', [PetController::class, 'update'])->name('pet.update');
    Route::delete('/admin/pet/{id}', [PetController::class, 'destroy'])->name('pet.destroy');

    // Kategori
    Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/admin/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/admin/kategori/{id}', [KategoriController::class, 'show'])->name('kategori.show');
    Route::get('/admin/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/admin/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Kategori Klinis
    Route::get('/admin/kategori-klinis', [KategoriKlinisController::class, 'index'])->name('kategori-klinis.index');
    Route::get('/admin/kategori-klinis/create', [KategoriKlinisController::class, 'create'])->name('kategori-klinis.create');
    Route::post('/admin/kategori-klinis', [KategoriKlinisController::class, 'store'])->name('kategori-klinis.store');
    Route::get('/admin/kategori-klinis/{id}', [KategoriKlinisController::class, 'show'])->name('kategori-klinis.show');
    Route::get('/admin/kategori-klinis/{id}/edit', [KategoriKlinisController::class, 'edit'])->name('kategori-klinis.edit');
    Route::put('/admin/kategori-klinis/{id}', [KategoriKlinisController::class, 'update'])->name('kategori-klinis.update');
    Route::delete('/admin/kategori-klinis/{id}', [KategoriKlinisController::class, 'destroy'])->name('kategori-klinis.destroy');

    // Kode Tindakan Terapi
    Route::get('/admin/kode-tindakan-terapi', [KodeTindakanTerapiController::class, 'index'])->name('kode-tindakan-terapi.index');
    Route::get('/admin/kode-tindakan-terapi/create', [KodeTindakanTerapiController::class, 'create'])->name('kode-tindakan-terapi.create');
    Route::post('/admin/kode-tindakan-terapi', [KodeTindakanTerapiController::class, 'store'])->name('kode-tindakan-terapi.store');
    Route::get('/admin/kode-tindakan-terapi/{id}', [KodeTindakanTerapiController::class, 'show'])->name('kode-tindakan-terapi.show');
    Route::get('/admin/kode-tindakan-terapi/{id}/edit', [KodeTindakanTerapiController::class, 'edit'])->name('kode-tindakan-terapi.edit');
    Route::put('/admin/kode-tindakan-terapi/{id}', [KodeTindakanTerapiController::class, 'update'])->name('kode-tindakan-terapi.update');
    Route::delete('/admin/kode-tindakan-terapi/{id}', [KodeTindakanTerapiController::class, 'destroy'])->name('kode-tindakan-terapi.destroy');

    // Role
    Route::get('/admin/role', [RoleController::class, 'index'])->name('role.index');
    Route::get('/admin/role/create', [RoleController::class, 'create'])->name('role.create');
    Route::post('/admin/role', [RoleController::class, 'store'])->name('role.store');
    Route::get('/admin/role/{id}', [RoleController::class, 'show'])->name('role.show');
    Route::get('/admin/role/{id}/edit', [RoleController::class, 'edit'])->name('role.edit');
    Route::put('/admin/role/{id}', [RoleController::class, 'update'])->name('role.update');
    Route::delete('/admin/role/{id}', [RoleController::class, 'destroy'])->name('role.destroy');

    // User
    Route::get('/admin/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/admin/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/admin/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/admin/user/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/admin/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/admin/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/admin/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

// Dokter Routes - Hanya untuk role Dokter
Route::middleware(['auth', 'dokter'])->group(function () {
    Route::get('/dokter/dashboarddokter', function() {
        return view('dokter.dashboarddokter');
    })->name('dokter.dashboard');
    
    // Data Pasien
    Route::get('/dokter/pasien', [DokterController::class, 'dataPasien'])->name('dokter.pasien.index');
    Route::get('/dokter/pasien/{id}', [DokterController::class, 'showPasien'])->name('dokter.pasien.show');
    
    // Rekam Medis
    Route::get('/dokter/rekam-medis', [DokterController::class, 'rekamMedis'])->name('dokter.rekam-medis.index');
    Route::get('/dokter/rekam-medis/{id}', [DokterController::class, 'showRekamMedis'])->name('dokter.rekam-medis.show');
    Route::get('/dokter/rekam-medis/{id}/edit', [DokterController::class, 'editRekamMedis'])->name('dokter.rekam-medis.edit');
    Route::put('/dokter/rekam-medis/{id}', [DokterController::class, 'updateRekamMedis'])->name('dokter.rekam-medis.update');
    
    // Profil Dokter
    Route::get('/dokter/profil', [DokterController::class, 'profil'])->name('dokter.profil.index');
    Route::get('/dokter/profil/edit', [DokterController::class, 'editProfil'])->name('dokter.profil.edit');
    Route::put('/dokter/profil', [DokterController::class, 'updateProfil'])->name('dokter.profil.update');
    Route::get('/dokter/profil/change-password', [DokterController::class, 'changePassword'])->name('dokter.profil.change-password');
    Route::put('/dokter/profil/update-password', [DokterController::class, 'updatePassword'])->name('dokter.profil.update-password');
});

// Perawat Routes - Hanya untuk role Perawat
Route::middleware(['auth', 'perawat'])->group(function () {
    Route::get('/perawat/dashboardperawat', function() {
        return view('perawat.dashboardperawat');
    })->name('perawat.dashboard');
    
    // Data Pasien
    Route::get('/perawat/pasien', [PerawatController::class, 'dataPasien'])->name('perawat.pasien.index');
    Route::get('/perawat/pasien/{id}', [PerawatController::class, 'showPasien'])->name('perawat.pasien.show');
    
    // Rekam Medis
    Route::get('/perawat/rekam-medis', [PerawatController::class, 'rekamMedis'])->name('perawat.rekam-medis.index');
    Route::get('/perawat/rekam-medis/create', [PerawatController::class, 'createRekamMedis'])->name('perawat.rekam-medis.create');
    Route::post('/perawat/rekam-medis', [PerawatController::class, 'storeRekamMedis'])->name('perawat.rekam-medis.store');
    Route::get('/perawat/rekam-medis/{id}', [PerawatController::class, 'showRekamMedis'])->name('perawat.rekam-medis.show');
    Route::get('/perawat/rekam-medis/{id}/edit', [PerawatController::class, 'editRekamMedis'])->name('perawat.rekam-medis.edit');
    Route::put('/perawat/rekam-medis/{id}', [PerawatController::class, 'updateRekamMedis'])->name('perawat.rekam-medis.update');
    Route::delete('/perawat/rekam-medis/{id}', [PerawatController::class, 'deleteRekamMedis'])->name('perawat.rekam-medis.delete');
    
    // Profil Perawat
    Route::get('/perawat/profil', [PerawatController::class, 'profil'])->name('perawat.profil.index');
    Route::get('/perawat/profil/edit', [PerawatController::class, 'editProfil'])->name('perawat.profil.edit');
    Route::put('/perawat/profil', [PerawatController::class, 'updateProfil'])->name('perawat.profil.update');
    Route::get('/perawat/profil/change-password', [PerawatController::class, 'changePassword'])->name('perawat.profil.change-password');
    Route::put('/perawat/profil/update-password', [PerawatController::class, 'updatePassword'])->name('perawat.profil.update-password');
});

// Resepsionis Routes - Hanya untuk role Resepsionis
Route::middleware(['auth', 'resepsionis'])->group(function () {
    Route::get('/resepsionis/dashboardresepsionis', function() {
        return view('resepsionis.dashboardresepsionis');
    })->name('resepsionis.dashboard');
    
    // Pemilik - Resepsionis bisa kelola pemilik
    Route::get('/resepsionis/pemilik', [PemilikController::class, 'index'])->name('resepsionis.pemilik.index');
    Route::get('/resepsionis/pemilik/create', [PemilikController::class, 'create'])->name('resepsionis.pemilik.create');
    Route::post('/resepsionis/pemilik', [PemilikController::class, 'store'])->name('resepsionis.pemilik.store');
    Route::get('/resepsionis/pemilik/{id}', [PemilikController::class, 'show'])->name('resepsionis.pemilik.show');
    Route::get('/resepsionis/pemilik/{id}/edit', [PemilikController::class, 'edit'])->name('resepsionis.pemilik.edit');
    Route::put('/resepsionis/pemilik/{id}', [PemilikController::class, 'update'])->name('resepsionis.pemilik.update');
    Route::delete('/resepsionis/pemilik/{id}', [PemilikController::class, 'destroy'])->name('resepsionis.pemilik.destroy');
    
    // Pet - Resepsionis bisa kelola pet
    Route::get('/resepsionis/pet', [PetController::class, 'index'])->name('resepsionis.pet.index');
    Route::get('/resepsionis/pet/create', [PetController::class, 'create'])->name('resepsionis.pet.create');
    Route::post('/resepsionis/pet', [PetController::class, 'store'])->name('resepsionis.pet.store');
    Route::get('/resepsionis/pet/{id}', [PetController::class, 'show'])->name('resepsionis.pet.show');
    Route::get('/resepsionis/pet/{id}/edit', [PetController::class, 'edit'])->name('resepsionis.pet.edit');
    Route::put('/resepsionis/pet/{id}', [PetController::class, 'update'])->name('resepsionis.pet.update');
    Route::delete('/resepsionis/pet/{id}', [PetController::class, 'destroy'])->name('resepsionis.pet.destroy');
    
    // Temu Dokter - Resepsionis bisa kelola reservasi
    Route::get('/resepsionis/temu-dokter', [ResepsionisController::class, 'indexTemuDokter'])->name('resepsionis.temu-dokter.index');
    Route::get('/resepsionis/temu-dokter/create', [ResepsionisController::class, 'createTemuDokter'])->name('resepsionis.temu-dokter.create');
    Route::post('/resepsionis/temu-dokter', [ResepsionisController::class, 'storeTemuDokter'])->name('resepsionis.temu-dokter.store');
    Route::get('/resepsionis/temu-dokter/{id}', [ResepsionisController::class, 'showTemuDokter'])->name('resepsionis.temu-dokter.show');
    Route::get('/resepsionis/temu-dokter/{id}/edit', [ResepsionisController::class, 'editTemuDokter'])->name('resepsionis.temu-dokter.edit');
    Route::put('/resepsionis/temu-dokter/{id}', [ResepsionisController::class, 'updateTemuDokter'])->name('resepsionis.temu-dokter.update');
    Route::delete('/resepsionis/temu-dokter/{id}', [ResepsionisController::class, 'deleteTemuDokter'])->name('resepsionis.temu-dokter.delete');
});

// Pemilik Routes - Hanya untuk role Pemilik (Read Only)
Route::middleware(['auth', 'pemilik'])->group(function () {
    Route::get('/pemilik/dashboardpemilik', function() {
        return view('pemilik.dashboardpemilik');
    })->name('pemilik.dashboard');
    
    // Debug route - hapus setelah testing
    Route::get('/pemilik/debug', function() {
        return response()->json([
            'user_id' => session('user_id'),
            'user_name' => session('user_name'),
            'user_role_name' => session('user_role_name'),
            'user_role_name_lower' => strtolower(session('user_role_name')),
        ]);
    });
    
    // Test profil tanpa controller
    Route::get('/pemilik/profil-test', function() {
        $userId = session('user_id');
        $pemilik = \App\Models\Pemilik::with(['user', 'pets'])->where('iduser', $userId)->first();
        
        if (!$pemilik) {
            return 'Pemilik tidak ditemukan untuk user_id: ' . $userId;
        }
        
        return view('pemilik.profil', compact('pemilik'));
    });
    
    // Lihat data pet milik sendiri
    Route::get('/pemilik/pets', [PemilikDashboardController::class, 'myPets'])->name('pemilik.pets');
    Route::get('/pemilik/pets/{id}', [PemilikDashboardController::class, 'showPet'])->name('pemilik.pets.show');
    
    // Jadwal Temu Dokter
    Route::get('/pemilik/jadwal-temu-dokter', [PemilikDashboardController::class, 'jadwalTemuDokter'])->name('pemilik.jadwal-temu-dokter');
    
    // Rekam Medis
    Route::get('/pemilik/rekam-medis', [PemilikDashboardController::class, 'rekamMedis'])->name('pemilik.rekam-medis');
    
    // Profil
    Route::get('/pemilik/profil', [PemilikDashboardController::class, 'profil'])->name('pemilik.profil');
    Route::get('/pemilik/profil/edit', [PemilikDashboardController::class, 'editProfil'])->name('pemilik.profil.edit');
    Route::put('/pemilik/profil', [PemilikDashboardController::class, 'updateProfil'])->name('pemilik.profil.update');
    
    // Change Password
    Route::get('/pemilik/change-password', [PemilikDashboardController::class, 'changePassword'])->name('pemilik.change-password');
    Route::put('/pemilik/change-password', [PemilikDashboardController::class, 'updatePassword'])->name('pemilik.update-password');
});


// Cek koneksi database
Route::get('/cek-koneksi', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        return "Koneksi ke database <strong>{$dbName}</strong> berhasil!";
    } catch (\Exception $e) {
        return "Gagal koneksi ke database: " . $e->getMessage();
    }
});
