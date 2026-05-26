<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@unitechaircon.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // Seed some sample HVAC products if none exist
        if (\App\Models\Product::count() === 0) {
            \App\Models\Product::create([
                'category' => 'vrf-systems',
                'subcategory' => 'vrf-v-plus-100-inverter',
                'title' => 'Blue Star VRF V Plus IV',
                'description' => 'High-efficiency Variable Refrigerant Flow system with 100% inverter compressor, ideal for high-rise commercial buildings.',
                'capacity' => '8 HP - 100 HP',
                'features' => ["100% Inverter Compressor", "Outstanding Part-Load Efficiency", "Advanced Oil Balancing Technology", "Quiet Operation Mode"],
                'brand' => 'Blue Star',
                'sort_order' => 1,
                'is_active' => true,
            ]);

            \App\Models\Product::create([
                'category' => 'vrf-systems',
                'subcategory' => 'vrf-v-s-side-discharge',
                'title' => 'Blue Star VRF V S - Side Discharge',
                'description' => 'Compact side discharge VRF system designed for residential and light commercial applications with space constraints.',
                'capacity' => '4 HP - 12 HP',
                'features' => ["Space-Saving Side Discharge", "Intelligent Temperature Control", "Long Piping Capability", "Hydrophilic Blue Fin Condenser"],
                'brand' => 'Blue Star',
                'sort_order' => 2,
                'is_active' => true,
            ]);

            \App\Models\Product::create([
                'category' => 'ducted-systems',
                'subcategory' => 'next-gen-inverter-packaged-ducted',
                'title' => 'Next-Gen Inverter Packaged AC',
                'description' => 'State-of-the-art inverter ducted split system offering precise temperature control and quiet performance for large offices.',
                'capacity' => '3.0 TR - 17.0 TR',
                'features' => ["Eco-Friendly R410A Refrigerant", "Active Inverter Technology", "Concealed Installation", "Rust-Resistant Body"],
                'brand' => 'Blue Star',
                'sort_order' => 3,
                'is_active' => true,
            ]);

            \App\Models\Product::create([
                'category' => 'chillers',
                'subcategory' => 'scroll-chillers',
                'title' => 'Air Cooled Scroll Chiller',
                'description' => 'Reliable air-cooled scroll chiller designed to meet cooling demands in medium to large commercial spaces.',
                'capacity' => '10 TR - 80 TR',
                'features' => ["High Efficiency Scroll Compressor", "Microprocessor Controller", "Compact Footprint", "Environment Friendly Refrigerant"],
                'brand' => 'Blue Star',
                'sort_order' => 4,
                'is_active' => true,
            ]);

            \App\Models\Product::create([
                'category' => 'chillers',
                'subcategory' => 'screw-chillers',
                'title' => 'Water Cooled Screw Chiller',
                'description' => 'High-capacity water-cooled screw chiller engineered for heavy-duty industrial process cooling and large scale installations.',
                'capacity' => '80 TR - 450 TR',
                'features' => ["Semi-Hermetic Twin Screw Compressor", "High Efficiency Shell & Tube Heat Exchangers", "Stepless Capacity Control", "User-friendly PLC Interface"],
                'brand' => 'Blue Star',
                'sort_order' => 5,
                'is_active' => true,
            ]);
        }
    }
}
