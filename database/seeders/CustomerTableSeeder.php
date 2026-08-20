<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CustomerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Customer::create([
            'name' => 'John Doe',
            'contact_no' => '1234567890',
            'address' => '123 Main St, City, Country',
            'restaurant_id' => '1',
        ]);

        Customer::create([
            'name' => 'Jane Smith',
                      'contact_no' => '2345678901',
            'address' => '456 Second St, City, Country',
            'restaurant_id' => '2',
        ]);

        Customer::create([
            'name' => 'Alice Johnson',

            'contact_no' => '3456789012',
            'address' => '789 Third St, City, Country',
            'restaurant_id' => '3',
        ]);

        Customer::create([
            'name' => 'Bob Brown',
                     'contact_no' => '4567890123',
            'address' => '101 Fourth St, City, Country',
            'restaurant_id' => '4',
        ]);

        Customer::create([
            'name' => 'Charlie White',

            'contact_no' => '5678901234',
            'address' => '202 Fifth St, City, Country',
            'restaurant_id' => '5',
        ]);
    }
}
