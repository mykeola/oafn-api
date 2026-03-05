<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create the oafn.bio client account
        $client = User::create([
            'name' => 'OAFN Bio Directory',
            'email' => 'api@oafn.bio',
            'password' => Hash::make('SecurePasswordHere123!'),
        ]);

        // 2. Generate the production API token
        $token = $client->createToken('production-api-token');

        // 3. Print the token to the terminal so you can copy it
        $this->command->info('-------------------------------------------');
        $this->command->info('Client Account Created Successfully!');
        $this->command->info('Email: api@oafn.bio');
        $this->command->info('Token: ' . $token->plainTextToken);
        $this->command->info('-------------------------------------------');
        $this->command->info('COPY THIS TOKEN NOW! It will not be shown again.');

        $this->call([
            SuperAdminSeeder::class,
            // You can add other seeders here later (like EventSeeder)
        ]);
    }
}