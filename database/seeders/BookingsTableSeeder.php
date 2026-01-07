<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Customer;

class BookingsTableSeeder extends Seeder
{
    public function run()
    {
        $room = Room::first();
        $customer = Customer::first();

        if ($room && $customer) {
            Booking::create([
                'room_id' => $room->id,
                'customer_id' => $customer->id,
                'check_in' => now()->toDateString(),
                'check_out' => now()->addDays(2)->toDateString(),
                'status' => 'confirmed',
                'total' => $room->price * 2,
            ]);
            $room->update(['status' => 'occupied']);
        }
    }
}
