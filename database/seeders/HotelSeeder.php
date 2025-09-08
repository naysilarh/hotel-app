<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        Hotel::create([
            'name' => 'Hotel Bintang Lima',
            'location' => 'Jakarta',
            'description' => 'Hotel mewah di pusat kota Jakarta.'
        ]);

        Hotel::create([
            'name' => 'Hotel Pantai Indah',
            'location' => 'Bali',
            'description' => 'Hotel dengan pemandangan laut yang menakjubkan.'
        ]);
    }
}
