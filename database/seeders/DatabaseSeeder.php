<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'nakmouyheng5@gmail.com',
            'password' => Hash::make('20080622'),
            'role'     => 'admin',
        ]);

        // Property owner
        $owner = User::create([
            'name'     => 'Owner',
            'email'    => 'sethamonypring@gmail.com',
            'password' => Hash::make('20080622'),
            'role'     => 'property_owner',
        ]);

        // Customer
        User::create([
            'name'     => 'Customer',
            'email'    => 'customer@hotel.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
        ]);

        // Room types
        $standard = RoomType::create([
            'name'        => 'Standard',
            'description' => 'Comfortable standard room with essential amenities.',
        ]);

        $suite = RoomType::create([
            'name'        => 'Suite',
            'description' => 'Spacious suite with premium furnishings and extra amenities.',
        ]);

        // Rooms linked to property owner
        Room::create([
            'room_type_id'    => $standard->id,
            'user_id'         => $owner->id,
            'name'            => 'Junior Suite',
            'price_per_night' => 110.00,
            'description'     => 'King bed, free Wi-Fi, and city view.',
            'image'           => 'https://dygjeuxqaprt3.cloudfront.net/margaritavilleatsea.com-1166063475/cms/cache/v2/6690198b21507.jpg/1105x640/fit/80/3d2d59bdb25d5cd2b1a00f59c24cc794.jpg',
            'capacity'        => 2,
            'status'          => 'available',
        ]);

        Room::create([
            'room_type_id'    => $suite->id,
            'user_id'         => $owner->id,
            'name'            => 'Executive Suite',
            'price_per_night' => 165.00,
            'description'     => 'Spacious room with lounge access and work desk.',
            'image'           => 'https://hiltonbonnetcreek.com/wp-content/uploads/2019/12/27-HBC-Executive-Suite-Disney-View-Bedroom-1765-Photoweb-K1SRU1-2019-LR-624x353.jpg',
            'capacity'        => 2,
            'status'          => 'available',
        ]);

        Room::create([
            'room_type_id'    => $suite->id,
            'user_id'         => $owner->id,
            'name'            => 'Super Deluxe',
            'price_per_night' => 220.00,
            'description'     => 'Corner suite with balcony and premium amenities.',
            'image'           => 'https://media-cdn.tripadvisor.com/media/photo-o/11/57/16/a3/super-deluxe-room.jpg',
            'capacity'        => 3,
            'status'          => 'available',
        ]);
    }
}
