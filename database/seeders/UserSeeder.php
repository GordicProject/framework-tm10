<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua role dari database
        $roles = Role::all()->keyBy('nama');
        
        // Data user untuk testing
        $users = [
            [
                'nama' => 'Admin Utama',
                'email' => 'admin@mail.com',
                'password' => Hash::make('admin123'),
                'role' => 'Administrator'
            ],
            [
                'nama' => 'Dr. Budi Santoso',
                'email' => 'dokter@mail.com',
                'password' => Hash::make('dokter123'),
                'role' => 'Dokter'
            ],
            [
                'nama' => 'Ns. Ani Wijaya',
                'email' => 'perawat@mail.com',
                'password' => Hash::make('perawat123'),
                'role' => 'Perawat'
            ],
            [
                'nama' => 'Siti Nurhaliza',
                'email' => 'resepsionis@mail.com',
                'password' => Hash::make('resepsionis123'),
                'role' => 'Resepsionis'
            ],
            [
                'nama' => 'Andi Wijaya',
                'email' => 'pemilik@mail.com',
                'password' => Hash::make('pemilik123'),
                'role' => 'Pemilik'
            ],
        ];

        foreach ($users as $userData) {
            // Cek apakah user sudah ada
            $existingUser = User::where('email', $userData['email'])->first();
            
            if (!$existingUser) {
                // Buat user baru
                $user = User::create([
                    'nama' => $userData['nama'],
                    'email' => $userData['email'],
                    'password' => $userData['password'],
                ]);

                // Ambil role
                $role = $roles->get($userData['role']);
                
                if ($role) {
                    // Insert ke role_user
                    DB::table('role_user')->insert([
                        'iduser' => $user->iduser,
                        'idrole' => $role->idrole,
                        'status' => 1
                    ]);
                    
                    echo "User {$userData['email']} dengan role {$userData['role']} berhasil dibuat!\n";
                }
            } else {
                echo "User {$userData['email']} sudah ada.\n";
            }
        }
    }
}
