@extends('layouts.app')

@section('content')
<h1>Bookings</h1>
<table class="table">
  <thead><tr><th>Room</th><th>Customer</th><th>Check In</th><th>Check Out</th><th>Total</th></tr></thead>
  <tbody>
    @foreach($bookings as $b)
      <tr>
        <td>{{ $b->room->number ?? '—' }}</td>
        <td>{{ $b->customer->name ?? '—' }}</td>
        <td>{{ $b->check_in }}</td>
        <td>{{ $b->check_out }}</td>
        <td>{{ $b->total }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
