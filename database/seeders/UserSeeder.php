<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Admin',
            'email'     => 'admin@instishape.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'jenis_kel' => 'L',
            'tgl_lahir' => '1990-01-01',
        ]);
    }
}
