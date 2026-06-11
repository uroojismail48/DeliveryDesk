@extends('layouts.admin')

@section('content')

<h2>Customer Details</h2>

<p><strong>Name:</strong> {{ $customer->name }}</p>
<p><strong>Email:</strong> {{ $customer->email }}</p>
<p><strong>ID:</strong> {{ $customer->id }}</p>

@endsection