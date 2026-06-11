@extends('layouts.agent')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3 class="mb-0">Customer Details</h3>

    <a href="{{ route('agent.customer.excel', $customer->id) }}"
       class="btn btn-success">
        <i class="fas fa-file-excel"></i> Download Excel
    </a>

</div>

    @if(isset($customer))

   
    <div class="card mb-4">
        <div class="card-header">
            Customer Information
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $customer->name ?? '-' }}</p>
                    <p><strong>Phone:</strong> {{ $customer->phone ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Email:</strong> {{ $customer->email ?? '-' }}</p>

                    <p>
                        <strong>Joined:</strong>
                        @if(!empty($customer->created_at))
                            {{ date('d M Y', strtotime($customer->created_at)) }}
                        @else
                            -
                        @endif
                    </p>
                </div>

            </div>

        </div>
    </div>

  
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h6>Total Parcels</h6>
                    <h3>{{ isset($parcels) ? $parcels->count() : 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card">

        <div class="card-header">
            Latest Parcel History
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Receiver</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($parcels ?? [] as $parcel)

                    <tr>
                        <td>{{ $parcel->tracking_id }}</td>
                        <td>{{ $parcel->receiver_name }}</td>
                        <td>{{ $parcel->receiver_phone }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ $parcel->status }}
                            </span>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No Parcel Found
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @else

    <div class="alert alert-danger">
        Customer Data Not Found
    </div>

    @endif

</div>

@endsection