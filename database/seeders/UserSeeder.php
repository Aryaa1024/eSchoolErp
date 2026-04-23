<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'super-admin',
            'admin',
            'user',
        ];

        foreach ($roles as $index => $role) {
            $email = $role . '@example.com';
            $displayName = ucfirst(str_replace('-', ' ', $role));

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $displayName,
                    'email' => $email,
                    'dial_code' => '+91',
                    'phone' => '900000000' . $index,
                    'password' => Hash::make('12345678'),
                ]
            );

            $user->syncRoles([$role]);
        }
    }
}
