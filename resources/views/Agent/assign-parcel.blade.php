@extends('layouts.agent')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Assign Parcel To Rider</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            Rider Information
        </div>

        <div class="card-body">

            <div class="row mb-3">

                <div class="col-md-6">
                    <strong>Name:</strong>
                    {{ $rider->name }}
                </div>

                <div class="col-md-6">
                    <strong>Phone:</strong>
                    {{ $rider->phone }}
                </div>

            </div>

            <form action="{{ route('agent.rider.assign.store', $rider->id) }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Select Parcel
                    </label>

                    <select name="parcel_id"
                            class="form-control"
                            required>

                        <option value="">
                            Select Parcel
                        </option>

                        @foreach($parcels as $parcel)

                        <option value="{{ $parcel->id }}">
                            {{ $parcel->tracking_id }}
                            -
                            {{ $parcel->receiver_name }}
                            -
                            {{ $parcel->receiver_city }}
                        </option>

                        @endforeach

                    </select>
                </div>

                <button type="submit"
                        class="btn btn-primary">
                    Assign Parcel
                </button>

                <a href="{{ route('agent.riders') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

@endsection