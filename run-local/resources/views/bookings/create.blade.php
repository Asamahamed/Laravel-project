@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white fw-bold">New Booking</div>
      <div class="card-body">
        <form method="POST" action="{{ route('bookings.store') }}">
          @csrf
          <div class="mb-3">
            <label for="room_id" class="form-label">Room</label>
            <select class="form-select" id="room_id" name="room_id" required>
              <option value="">Select a room</option>
              @foreach($rooms as $room)
                <option value="{{ $room->id }}">Room {{ $room->number }} ({{ ucfirst($room->type) }}, ${{ $room->price }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="customer_id" class="form-label">Customer</label>
            <select class="form-select" id="customer_id" name="customer_id" required>
              <option value="">Select a customer</option>
              @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="check_in" class="form-label">Check In</label>
            <input type="date" class="form-control" id="check_in" name="check_in" required>
          </div>
          <div class="mb-3">
            <label for="check_out" class="form-label">Check Out</label>
            <input type="date" class="form-control" id="check_out" name="check_out" required>
          </div>
          <button type="submit" class="btn btn-success">Book Room</button>
          <a href="{{ route('bookings.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
