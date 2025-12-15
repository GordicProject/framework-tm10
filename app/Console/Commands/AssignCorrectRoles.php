<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;

class AssignCorrectRoles extends Command
{
    protected $signature = 'user:assign-correct-roles';
    protected $description = 'Assign correct roles to users based on their email';

    public function handle()
    {
        $this->info('Assigning correct roles to users...');
        
        // Define user-role mapping based on email
        $userRoleMap = [
            'admin@mail.com' => 'Administrator',
            'dokter@mail.com' => 'Dokter',
            'perawat@mail.com' => 'Perawat',
            'resepsionis@mail.com' => 'Resepsionis',
            'pemilik@mail.com' => 'Pemilik',
        ];
        
        foreach ($userRoleMap as $email => $roleName) {
            $user = User::where('email', $email)->first();
            $role = Role::where('nama_role', $roleName)->first();
            
            if ($user && $role) {
                // Delete existing role assignments for this user
                DB::table('role_user')->where('iduser', $user->iduser)->delete();
                
                // Insert correct role
                DB::table('role_user')->insert([
                    'iduser' => $user->iduser,
                    'idrole' => $role->idrole,
                    'status' => 1
                ]);
                
                $this->info("Assigned role '{$roleName}' to user: {$user->nama} ({$email})");
            }
        }
        
        $this->info("Done! All test users now have correct roles.");
        
        return 0;
    }
}
