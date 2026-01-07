@extends('layouts.app')

@section('content')
<h1>Rooms</h1>
<table class="table">
  <thead><tr><th>Number</th><th>Type</th><th>Price</th><th>Status</th></tr></thead>
  <tbody>
    @foreach($rooms as $room)
      <tr>
        <td><a href="{{ route('rooms.show', $room) }}">{{ $room->number }}</a></td>
        <td>{{ $room->type }}</td>
        <td>{{ $room->price }}</td>
        <td>{{ $room->status }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
