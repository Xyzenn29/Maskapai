<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // Create Maskapai User
        User::create([
            'name' => 'Maskapai Manager',
            'email' => 'maskapai@gmail.com',
            'password' => Hash::make('maskapai123'),
            'role' => 'maskapai',
            'phone' => '081234567891',
        ]);

        // Create Regular Users
        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '081234567892',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '081234567893',
        ]);

        // Create Airports
        $airports = [
            ['code' => 'CGK', 'name' => 'Soekarno-Hatta International Airport', 'city' => 'Jakarta', 'country' => 'Indonesia', 'description' => 'Bandara utama Jakarta'],
            ['code' => 'DPS', 'name' => 'Ngurah Rai International Airport', 'city' => 'Bali', 'country' => 'Indonesia', 'description' => 'Bandara Bali'],
            ['code' => 'SUB', 'name' => 'Juanda International Airport', 'city' => 'Surabaya', 'country' => 'Indonesia', 'description' => 'Bandara Surabaya'],
            ['code' => 'UPG', 'name' => 'Sultan Hasanuddin International Airport', 'city' => 'Makassar', 'country' => 'Indonesia', 'description' => 'Bandara Makassar'],
            ['code' => 'KNO', 'name' => 'Kualanamu International Airport', 'city' => 'Medan', 'country' => 'Indonesia', 'description' => 'Bandara Medan'],
            ['code' => 'BDO', 'name' => 'Husein Sastranegara International Airport', 'city' => 'Bandung', 'country' => 'Indonesia', 'description' => 'Bandara Bandung'],
            ['code' => 'JOG', 'name' => 'Adisucipto International Airport', 'city' => 'Yogyakarta', 'country' => 'Indonesia', 'description' => 'Bandara Yogyakarta'],
            ['code' => 'SRG', 'name' => 'Ahmad Yani International Airport', 'city' => 'Semarang', 'country' => 'Indonesia', 'description' => 'Bandara Semarang'],
        ];

        foreach ($airports as $airport) {
            Airport::create($airport);
        }

        // Create Sample Flights
        $airportIds = Airport::pluck('id')->toArray();
        $airlines = ['Garuda Indonesia', 'Lion Air', 'Citilink', 'AirAsia', 'Batik Air'];

        for ($i = 1; $i <= 20; $i++) {
            $originId = $airportIds[array_rand($airportIds)];
            $destinationId = $airportIds[array_rand($airportIds)];
            
            // Make sure origin and destination are different
            while ($originId === $destinationId) {
                $destinationId = $airportIds[array_rand($airportIds)];
            }

            $departureTime = now()->addDays(rand(1, 30))->addHours(rand(6, 20));
            $arrivalTime = $departureTime->copy()->addHours(rand(1, 4));

            Flight::create([
                'flight_number' => strtoupper(substr($airlines[array_rand($airlines)], 0, 2)) . rand(100, 999),
                'origin_airport_id' => $originId,
                'destination_airport_id' => $destinationId,
                'departure_time' => $departureTime,
                'arrival_time' => $arrivalTime,
                'price' => rand(500000, 3000000),
                'available_seats' => $totalSeats = rand(100, 200),
                'total_seats' => $totalSeats,
                'airline_name' => $airlines[array_rand($airlines)],
                'aircraft_type' => ['Boeing 737', 'Airbus A320', 'Boeing 777'][array_rand(['Boeing 737', 'Airbus A320', 'Boeing 777'])],
                'status' => 'scheduled',
            ]);
        }
    }
}
