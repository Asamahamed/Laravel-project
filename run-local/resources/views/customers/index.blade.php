@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="fw-bold">Customers</h1>
</div>
<div class="row g-4">
  @foreach($customers as $customer)
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title mb-2">
            <a href="{{ route('customers.show', $customer) }}" class="text-decoration-none">{{ $customer->name }}</a>
          </h5>
          <p class="mb-1"><span class="fw-semibold">Email:</span> {{ $customer->email }}</p>
          <p class="mb-1"><span class="fw-semibold">Phone:</span> {{ $customer->phone }}</p>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
