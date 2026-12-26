<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'IronPeak Director',
            'email' => 'admin@ironpeak.club',
            'password' => Hash::make('password'),
            'status' => 'active',
        ])->assignRole('super_admin');
    }
}
