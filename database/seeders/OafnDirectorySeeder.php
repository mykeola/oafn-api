<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Membership\Models\MemberProfile;
use Modules\Products\Models\Product;

class OafnDirectorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Founders & Pioneers as specialized members [cite: 64, 71]
        $pioneers = [
            ['name' => 'Alh. Ibrahim Abbagubio', 'role' => 'farmer'],
            ['name' => 'Prince Peter Okedare Bakare', 'role' => 'processor'],
        ];

        foreach ($pioneers as $pioneer) {
            MemberProfile::create([
                'organization_name' => $pioneer['name'] . " Organic Ventures",
                'role' => $pioneer['role'],
                'state' => 'Kano',
                'certification_status' => 'pgs_certified', // [cite: 140]
            ]);
        }

        // 2. Seed Organic Products [cite: 88, 135]
        $products = [
            ['name' => 'Neem Bio-Fertilizer', 'category' => 'Inputs'],
            ['name' => 'Certified Ofada Rice', 'category' => 'Crops'],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}