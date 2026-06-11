@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Payment Management</h3>

        <a href="#" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i>
            Export Excel
        </a>
    </div>

    
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h6>Total Revenue</h6>
                    <h3>
                        Rs {{ $codPayments->sum('amount') + $onlinePayments->sum('amount') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h6>COD Revenue</h6>
                    <h3>
                        Rs {{ $codPayments->sum('amount') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h6>Online Revenue</h6>
                    <h3>
                        Rs {{ $onlinePayments->sum('amount') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h6>Pending Payments</h6>
                    <h3>
                        {{ $pendingPayments->count() }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card">

        <div class="card-header">

            <div class="row">

                <div class="col-md-6">
                    <h5 class="mb-0">Payment Records</h5>
                </div>

                <div class="col-md-6">
                    <input type="text"
                           class="form-control"
                           placeholder="Search Tracking ID / Customer">
                </div>

            </div>

        </div>

        <div class="card-body">

            
            <ul class="nav nav-tabs mb-3">

                <li class="nav-item">
                    <button class="nav-link active"
                            data-bs-toggle="tab"
                            data-bs-target="#cod">
                        COD Payments
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link"
                            data-bs-toggle="tab"
                            data-bs-target="#online">
                        Online Payments
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link"
                            data-bs-toggle="tab"
                            data-bs-target="#pending">
                        Pending Payments
                    </button>
                </li>

            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="cod">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Customer</th>
                                <th>Receiver</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($codPayments as $payment)

                            <tr>
                                <td>{{ $payment->tracking_id }}</td>
                                <td>{{ $payment->sender_name }}</td>
                                <td>{{ $payment->receiver_name }}</td>
                                <td>Rs {{ $payment->amount ?? 0 }}</td>

                                <td>
                                    <span class="badge bg-warning">
                                        COD
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    No COD Payments Found
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- ONLINE TAB -->
                <div class="tab-pane fade" id="online">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Customer</th>
                                <th>Receiver</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($onlinePayments as $payment)

                            <tr>
                                <td>{{ $payment->tracking_id }}</td>
                                <td>{{ $payment->sender_name }}</td>
                                <td>{{ $payment->receiver_name }}</td>
                                <td>Rs {{ $payment->amount ?? 0 }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        Paid
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    No Online Payments Found
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            
                <div class="tab-pane fade" id="pending">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Customer</th>
                                <th>Receiver</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($pendingPayments as $payment)

                            <tr>
                                <td>{{ $payment->tracking_id }}</td>
                                <td>{{ $payment->sender_name }}</td>
                                <td>{{ $payment->receiver_name }}</td>
                                <td>Rs {{ $payment->amount ?? 0 }}</td>

                                <td>
                                    <span class="badge bg-danger">
                                        Pending
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    No Pending Payments Found
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection