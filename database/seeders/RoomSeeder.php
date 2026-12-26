<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create([
            'name' => 'Junior Suite',
            'price_per_night' => 110,
            'description' => 'King bed, free Wi-Fi, and city view.',
            'image' => 'room-1.jpg',
        ]);

        Room::create([
            'name' => 'Executive Suite',
            'price_per_night' => 165,
            'description' => 'Spacious room with lounge access and work desk.',
            'image' => 'room-2.jpg',
        ]);

        Room::create([
            'name' => 'Super Deluxe',
            'price_per_night' => 220,
            'description' => 'Corner suite with balcony and premium amenities.',
            'image' => 'room-3.jpg',
        ]);
    }
}