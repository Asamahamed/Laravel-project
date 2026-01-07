@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="fw-bold">Bookings</h1>
</div>
<div class="row g-4">
  @foreach($bookings as $b)
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title mb-2">Room <span class="fw-bold">{{ $b->room->number ?? '—' }}</span></h5>
          <p class="mb-1"><span class="fw-semibold">Customer:</span> {{ $b->customer->name ?? '—' }}</p>
          <p class="mb-1"><span class="fw-semibold">Check In:</span> {{ $b->check_in }}</p>
          <p class="mb-1"><span class="fw-semibold">Check Out:</span> {{ $b->check_out }}</p>
          <p class="mb-1"><span class="fw-semibold">Total:</span> ${{ $b->total }}</p>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
