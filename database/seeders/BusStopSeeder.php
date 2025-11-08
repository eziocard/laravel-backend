<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusStopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bus_stops')->insert([
            'location'=>'S-40/ km 5,7',
            'city'=>'Temuco',
            'region'=>'La Araucania',
            'country'=> 'Chile',
            
        ]);
    }
}
