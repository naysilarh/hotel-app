<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Hotel;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $hotel1 = Hotel::where('name', 'Hotel Bintang Lima')->first();
        $hotel2 = Hotel::where('name', 'Hotel Pantai Indah')->first();

        Room::create([
            'hotel_id' => $hotel1->id,
            'room_number' => '101',
            'type' => 'Deluxe',
            'price' => 1500000,
            'available' => true
        ]);

        Room::create([
            'hotel_id' => $hotel1->id,
            'room_number' => '102',
            'type' => 'Suite',
            'price' => 2500000,
            'available' => false
        ]);

        Room::create([
            'hotel_id' => $hotel2->id,
            'room_number' => '201',
            'type' => 'Single',
            'price' => 500000,
            'available' => true
        ]);
    }
}

