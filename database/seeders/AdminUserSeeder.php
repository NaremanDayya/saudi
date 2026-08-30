<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'علاء طويش',
            'email' => 'alaa-aldeein@hotmail.com',
            'password' => Hash::make('Alaa@1985'),
        ]);

        User::create([
            'name' => 'manager test',
            'email' => 'manager@hr.com',
            'password' => Hash::make('Password'),
        ]);
    }
}
