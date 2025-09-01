<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'first name' => 'Admin',
            'last name' => 'Admin',
            'middle name' => 'Admin',
            'age' => 1,
            'gender_id' => '1',
            'address' => 'Admin',
            'email' => 'admin@yahoo.com',
            'contact_number' => '09123456789',
            'suffix_name' => 'Jr.',
            'user_id' => '1',
            'password' => Hash::make('Administratorpassword'),
        ]);
    }
}
