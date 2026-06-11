@extends('layouts.agent')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Rider Management</h3>
    </div>

    <div class="card">

        <div class="card-header">
            All Riders
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($riders as $rider)

                    <tr>
                        <td>{{ $rider->id }}</td>
                        <td>{{ $rider->name }}</td>
                        <td>{{ $rider->phone }}</td>
                        <td>{{ $rider->email }}</td>

                        <td>

                           <a href="{{ route('agent.rider.assign',$rider->id) }}"
   class="btn btn-warning btn-sm">
    Assign Parcel
</a>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Riders Found
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection