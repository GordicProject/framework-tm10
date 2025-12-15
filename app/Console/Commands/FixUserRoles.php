<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;

class FixUserRoles extends Command
{
    protected $signature = 'user:fix-roles';
    protected $description = 'Assign default roles to users who do not have any role';

    public function handle()
    {
        $this->info('Checking users without roles...');
        
        // Get all users with their roles
        $users = User::with('roles')->get();
        
        // Get default role (you can change this)
        $defaultRole = Role::where('nama_role', 'Pemilik')->first();
        
        if (!$defaultRole) {
            $this->error('Default role "Pemilik" not found!');
            return 1;
        }
        
        $fixed = 0;
        foreach ($users as $user) {
            // Check if user has no active roles
            $hasActiveRole = DB::table('role_user')
                ->where('iduser', $user->iduser)
                ->where('status', 1)
                ->exists();
            
            if (!$hasActiveRole) {
                // Assign default role
                DB::table('role_user')->insert([
                    'iduser' => $user->iduser,
                    'idrole' => $defaultRole->idrole,
                    'status' => 1
                ]);
                
                $this->info("Assigned role '{$defaultRole->nama_role}' to user: {$user->nama} ({$user->email})");
                $fixed++;
            }
        }
        
        if ($fixed > 0) {
            $this->info("Successfully assigned roles to {$fixed} user(s)!");
        } else {
            $this->info("All users already have roles assigned.");
        }
        
        return 0;
    }
}
