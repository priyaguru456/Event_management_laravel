<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'priyaguru456@gmail.com'], // check by email
            [
                'name' => 'Priya Guru',
                'password' => Hash::make('gurupriya@456'),
            ]
        );
    }
}
