<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Quản trị viên',
            'email' => 'admin@kkeyboard',
            'password' => 'password',
            'phone' => '0909000001',
            'address' => '3/2, Ninh Kiều, Cần Thơ',
        ]);
        $admin->forceFill(['role' => User::ROLE_ADMIN, 'email_verified_at' => now()])->save();

        User::create([
            'name' => 'Nguyễn Văn Khách',
            'email' => 'guest@kkeyboard',
            'password' => 'password',
            'phone' => '0909000002',
            'address' => '30/4, Xuân Khánh, Ninh Kiều, Cần Thơ',
        ])->forceFill(['email_verified_at' => now()])->save();

        User::factory(8)->create();
    }
}
