<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:reset-password';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset password untuk semua user testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = [
            ['email' => 'admin@mail.com', 'password' => 'admin123'],
            ['email' => 'dokter@mail.com', 'password' => 'dokter123'],
            ['email' => 'perawat@mail.com', 'password' => 'perawat123'],
            ['email' => 'resepsionis@mail.com', 'password' => 'resepsionis123'],
            ['email' => 'pemilik@mail.com', 'password' => 'pemilik123'],
        ];

        foreach ($users as $userData) {
            $user = User::where('email', $userData['email'])->first();
            if ($user) {
                $user->password = Hash::make($userData['password']);
                $user->save();
                $this->info("Password {$userData['email']} berhasil direset ke: {$userData['password']}");
            } else {
                $this->warn("User {$userData['email']} tidak ditemukan");
            }
        }

        $this->info("\nSemua password berhasil direset!");
        $this->info("Silakan login dengan kredensial berikut:");
        $this->table(
            ['Email', 'Password'],
            [
                ['admin@mail.com', 'admin123'],
                ['dokter@mail.com', 'dokter123'],
                ['perawat@mail.com', 'perawat123'],
                ['resepsionis@mail.com', 'resepsionis123'],
                ['pemilik@mail.com', 'pemilik123'],
            ]
        );
    }
}
