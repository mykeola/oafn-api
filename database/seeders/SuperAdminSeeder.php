<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\Models\Admin; // Make sure to import the new Admin model!
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@oafn.org'],
            [
                'name' => 'OAFN Super Admin',
                'password' => Hash::make('AdminSecret2026!'),
            ]
        );

        $this->command->info('Isolated Super Admin seeded successfully! Email: admin@oafn.org');
    }
}