@extends('layouts.app')

@section('content')
<h1>Customers</h1>
<table class="table">
  <thead><tr><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
  <tbody>
    @foreach($customers as $customer)
      <tr>
        <td><a href="{{ route('customers.show', $customer) }}">{{ $customer->name }}</a></td>
        <td>{{ $customer->email }}</td>
        <td>{{ $customer->phone }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
