<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

        $email = env('KUROLABS_ADMIN_EMAIL', 'admin@kurolabs.com');
        $password = env('KUROLABS_ADMIN_PASSWORD', 'Admin123!');

        User::updateOrCreate(
            ['email' => $email],
            [
                'role_id' => $adminRole->id,
                'name' => 'Admin Kurolabs',
                'password' => Hash::make($password),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}
