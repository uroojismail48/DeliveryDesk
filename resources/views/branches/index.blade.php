@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Branches</h2>

        <a href="{{ route('branches.create') }}"
           class="btn btn-primary">
            Add Branch
        </a>
    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>City</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($branches as $branch)

            <tr>
                <td>{{ $branch->branch_code }}</td>
                <td>{{ $branch->name }}</td>
                <td>{{ $branch->city }}</td>
                <td>{{ $branch->phone }}</td>
                <td>{{ $branch->status }}</td>

                <td>
                    <a href="{{ route('branches.edit',$branch) }}"
                       class="btn btn-warning btn-sm">
                       Edit
                    </a>

                    <form action="{{ route('branches.destroy',$branch) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection