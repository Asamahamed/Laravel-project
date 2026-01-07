<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Customer;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room','customer'])->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms = Room::where('status','available')->get();
        $customers = Customer::all();
        return view('bookings.create', compact('rooms','customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_id' => 'required|exists:customers,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $room = Room::findOrFail($data['room_id']);
        $days = (new \DateTime($data['check_in']))->diff(new \DateTime($data['check_out']))->days;
        $total = $days * $room->price;

        Booking::create(array_merge($data, ['total' => $total, 'status' => 'confirmed']));

        $room->update(['status' => 'occupied']);

        return redirect()->route('bookings.index');
    }

    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }
}
