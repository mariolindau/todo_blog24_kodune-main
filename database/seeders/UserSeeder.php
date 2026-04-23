<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        $now = now();

        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Admin Kasutaja',
                'email' => 'admin@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('admin1234'),
                'permissions' => json_encode([
                    'platform.index' => true,
                    'platform.posts' => true,
                    'platform.comments' => true,
                    'platform.todos' => true,
                    'platform.settings.comments' => true,
                    'platform.settings.reactions' => true,
                    'platform.systems.roles' => true,
                    'platform.systems.users' => true,
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Madis Karu',
                'email' => 'madis@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('madis1234'),
                'permissions' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'Jüri Õun',
                'email' => 'jyri@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('jyri1234'),
                'permissions' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'name' => 'Marta Mars',
                'email' => 'marta@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('marta1234'),
                'permissions' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
