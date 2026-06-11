@extends('layouts.agent')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Agent Dashboard</h3>

   
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Parcels</h5>
                    <h2>{{ $totalParcels }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Pending</h5>
                    <h2>{{ $pendingParcels }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Picked Up</h5>
                    <h2>{{ $pickedParcels }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Delivered</h5>
                    <h2>{{ $deliveredParcels }}</h2>
                </div>
            </div>
        </div>

    </div>


    <div class="card mb-3">
        <div class="card-body">

            <a href="{{ route('agent.dashboard') }}" class="btn btn-primary">
                Total Parcels ({{ $totalParcels }})
            </a>

            <a href="{{ route('agent.dashboard.status','Pending') }}" class="btn btn-warning">
                Pending ({{ $pendingParcels }})
            </a>

            <a href="{{ route('agent.dashboard.status','Picked Up') }}" class="btn btn-info">
                Picked Up ({{ $pickedParcels }})
            </a>

            <a href="{{ route('agent.dashboard.status','Delivered') }}" class="btn btn-success">
                Delivered ({{ $deliveredParcels }})
            </a>

        </div>
    </div>

    
    <div class="card">
        <div class="card-header">
            Parcel List
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Receiver</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($parcels as $parcel)
                    <tr>
                        <td>{{ $parcel->tracking_id }}</td>
                        <td>{{ $parcel->receiver_name }}</td>
                        <td>{{ $parcel->receiver_phone }}</td>
                        <td>{{ $parcel->receiver_city }}</td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $parcel->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No Parcels Found
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection