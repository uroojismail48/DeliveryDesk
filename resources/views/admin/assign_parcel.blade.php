@extends('layouts.admin')

@section('content')

<div class="container mt-4">

    <h2>Assign Parcel</h2>

    <form action="{{ route('agent.assign-parcel') }}" method="POST">

        @csrf

        <input type="hidden"
               name="rider_id"
               value="{{ $rider->id }}">

        <div class="mb-3">
            <label class="form-label">
                Select Parcel
            </label>

            <select name="parcel_id"
                    class="form-control"
                    required>

                <option value="">
                    -- Select Parcel --
                </option>

                @foreach($parcels as $parcel)

                <option value="{{ $parcel->id }}">
                    {{ $parcel->tracking_id }}
                    -
                    {{ $parcel->sender_name }}
                    →
                    {{ $parcel->receiver_name }}
                </option>

                @endforeach

            </select>
        </div>

        <button type="submit"
                class="btn btn-primary">
            Assign Parcel
        </button>

    </form>

</div>

@endsection