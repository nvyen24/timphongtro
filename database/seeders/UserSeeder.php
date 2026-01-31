<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // KHÔNG truncate nếu bạn vẫn cần admin
        User::create([
            'name' => 'User',
            'full_name' => 'nva',
            'email' => 'user@example.com',
            'phone_number' => '0987654321',
            'is_admin' => 0, // 👈 USER THƯỜNG
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('123'),
            'avatar_path' => 'default_avatar.jpg',
        ]);
    }
}
