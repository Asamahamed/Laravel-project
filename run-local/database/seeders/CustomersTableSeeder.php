<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomersTableSeeder extends Seeder
{
    public function run()
    {
        Customer::insert([
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'phone' => '555-0100'],
            ['name' => 'Bob Smith', 'email' => 'bob@example.com', 'phone' => '555-0110'],
        ]);
    }
}
