@extends('layouts.agent')

@section('content')

<div class="container-fluid">
    <h3>Parcel Details</h3>

    <div class="card">
        <div class="card-body">

            <p><strong>Tracking ID:</strong> {{ $parcel->tracking_id }}</p>
            <p><strong>Sender:</strong> {{ $parcel->sender_name }}</p>
            <p><strong>Receiver:</strong> {{ $parcel->receiver_name }}</p>
            <p><strong>Status:</strong> {{ $parcel->status }}</p>

        </div>
    </div>
</div>

@endsection