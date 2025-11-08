<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // ← IMPORTANTE

class BusesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buses')->insert([
            [
                'line' => '1',
                'variant' => 'B',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '1',
                'variant' => 'C',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '2',
                'variant' => 'B',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '2',
                'variant' => 'C',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '2',
                'variant' => 'D',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '5',
                'variant' => 'A',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '5',
                'variant' => 'B',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '5',
                'variant' => 'C',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
            [
                'line' => '5',
                'variant' => 'D',
                'city' => 'Temuco',
                'region' => 'La Araucania',
            ],
        ]);
    }
}
