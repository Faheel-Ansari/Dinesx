<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ResturantTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Restaurant::create([
            [
                'name' => 'Restaurant 1',
                'b_address' => '123 First Street, City, Country',
                'contact' => '1234567890',
                'url' => 'https://restaurant1.com',
                'license_no' => 'R123456',
                'table_capacity' => 15,
                'offer' => '10% off on all items',
                'paypal' => 'restaurant1@paypal.com',
            ],
            [
                'name' => 'Restaurant 2',
                'b_address' => '456 Second Avenue, City, Country',
                'contact' => '2345678901',
                'url' => 'https://restaurant2.com',
                'license_no' => 'R234567',
                'table_capacity' => 10,
                'offer' => 'Free delivery for orders above $50',
                'paypal' => 'restaurant2@paypal.com',
            ],
            [
                'name' => 'Restaurant 3',
                'b_address' => '789 Third Boulevard, City, Country',
                'contact' => '3456789012',
                'url' => 'https://restaurant3.com',
                'license_no' => 'R345678',
                'table_capacity' => 8,
                'offer' => 'Free dessert with every main course',
                'paypal' => 'restaurant3@paypal.com',
            ],
            [
                'name' => 'Restaurant 4',
                'b_address' => '101 Fourth Road, City, Country',
                'contact' => '4567890123',
                'url' => 'https://restaurant4.com',
                'license_no' => 'R456789',
                'table_capacity' => 12,
                'offer' => 'Buy 1 get 1 free on appetizers',
                'paypal' => 'restaurant4@paypal.com',
            ],
            [
                'name' => 'Restaurant 5',
                'b_address' => '202 Fifth Lane, City, Country',
                'contact' => '5678901234',
                'url' => 'https://restaurant5.com',
                'license_no' => 'R567890',
                'table_capacity' => 14,
                'offer' => '20% off for first-time customers',
                'paypal' => 'restaurant5@paypal.com',
            ],
        ]);
    }
}
