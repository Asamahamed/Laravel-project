@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="fw-bold">Rooms</h1>
  <a href="{{ route('bookings.create') }}" class="btn btn-primary">New Booking</a>
</div>
<div class="row g-4">
  @foreach($rooms as $room)
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title mb-2">
            <a href="{{ route('rooms.show', $room) }}" class="text-decoration-none">Room {{ $room->number }}</a>
          </h5>
          <p class="mb-1"><span class="fw-semibold">Type:</span> {{ ucfirst($room->type) }}</p>
          <p class="mb-1"><span class="fw-semibold">Price:</span> ${{ $room->price }}</p>
          <span class="badge {{ $room->status == 'available' ? 'bg-success' : 'bg-secondary' }}">
            {{ ucfirst($room->status) }}
          </span>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
