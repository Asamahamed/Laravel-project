<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomsTableSeeder extends Seeder
{
    public function run()
    {
        Room::insert([
            ['number' => '101', 'type' => 'single', 'price' => 50, 'status' => 'available'],
            ['number' => '102', 'type' => 'double', 'price' => 80, 'status' => 'available'],
            ['number' => '201', 'type' => 'suite', 'price' => 150, 'status' => 'available'],
        ]);
    }
}
