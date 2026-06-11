@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<style>
.dashboard-card{
    background:#161616;
    border:1px solid rgba(255,255,255,.06);
    border-radius:16px;
}

.dashboard-card .card-body{
    padding:25px;
}

.dashboard-card h3{
    color:#f97316;
    font-weight:700;
    margin-bottom:5px;
}

.dashboard-card p{
    color:#888;
    margin:0;
}

.orders-card{
    background:#161616;
    border:1px solid rgba(255,255,255,.06);
    border-radius:16px;
    overflow:hidden;
}

.orders-header{
    padding:18px 22px;
    border-bottom:1px solid rgba(255,255,255,.06);
}

.orders-header h4{
    color:#fff;
    margin:0;
    font-weight:700;
}

.orders-table{
    margin:0;
}

.orders-table thead{
    background:#1c1c1c;
}

.orders-table th{
    color:#888;
    border:none;
    padding:15px;
    font-size:12px;
    text-transform:uppercase;
}

.orders-table td{
    color:#000;
    border-color:rgba(255,255,255,.05);
    padding:15px;
}

.orders-table tbody tr:hover{
    background:#1c1c1c;
}

.empty-row{
    color:#888;
    text-align:center;
}
.dashboard-tabs{
    background:#161616;
    border:1px solid rgba(255,255,255,.06);
    border-radius:16px;
    padding:15px;
}

.dashboard-tabs .nav-link{
    background:#1c1c1c;
    color:#888;
    border:none;
    margin-right:8px;
}

.dashboard-tabs .nav-link.active{
    background:#f97316;
    color:#fff;
}
</style>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="card-body">
                <h3>{{ $totalOrders }}</h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>
<div class="col-md-3 mb-3">
    <div class="dashboard-card">
        <div class="card-body">
            <h3>{{ $deliveredParcels }}</h3>
            <p>Delivered Parcels</p>
        </div>
    </div>
</div>
<div class="col-md-3 mb-3">
    <div class="dashboard-card">
        <div class="card-body">
            <h3>{{ $pendingShipments }}</h3>
            <p>Pending Shipments</p>
        </div>
    </div>
</div>
<div class="col-md-3 mb-3">
    <div class="dashboard-card">
        <div class="card-body">
            <h3>{{ $topRiders->count() }}</h3>
            <p>Top Riders</p>
        </div>
    </div>
</div>

<div class="col-md-3 mb-3">
    <div class="dashboard-card">
        <div class="card-body">
            <h3>{{ count($dailyBookings) }}</h3>
            <p>Daily Bookings</p>
        </div>
    </div>
</div>

<div class="dashboard-tabs mb-4">
    <ul class="nav nav-pills">

        <li class="nav-item">
            <button class="nav-link active"
                    onclick="showSection('totalOrders', this)">
                Total Orders
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    onclick="showSection('deliveredOrders', this)">
                Delivered Parcels
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    onclick="showSection('pendingOrders', this)">
                Pending Shipments
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    onclick="showSection('topRiders', this)">
                Top Riders
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    onclick="showSection('dailyBookings', this)">
                Daily Booking
            </button>
        </li>

    </ul>
</div>

</div>

<div id="totalOrders" class="orders-card dashboard-section">

    <div class="orders-header">
        <h4>Total Orders</h4>
    </div>
    

    <div class="table-responsive">

        <table class="table orders-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tracking ID</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>City</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)

                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->tracking_id }}</td>
                    <td>{{ $order->sender_name }}</td>
                    <td>{{ $order->receiver_name }}</td>
                    <td>{{ $order->delivery_city }}</td>
                    <td>Rs {{ number_format($order->total_charge,0) }}</td>
                    <td>{!! $order->status_badge !!}</td>
                   <td>{{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}</td>
                </tr>

                @empty

                <tr>
                    <td colspan="8" class="empty-row">
                        No Orders Found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>




    <div id="deliveredOrders"
     class="orders-card mt-4 dashboard-section"
     style="display:none;">
      <div class="orders-header">
        <h4>Delivered Orders</h4>
    </div>

    <div class="table-responsive">

        <table class="table orders-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tracking ID</th>
                    <th>Receiver</th>
                    <th>City</th>
                    <th>Amount</th>
                    <th>Delivered Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($deliveredOrders as $parcel)

                <tr>
                    <td>#{{ $parcel->id }}</td>
                    <td>{{ $parcel->tracking_id }}</td>
                    <td>{{ $parcel->receiver_name }}</td>
                    <td>{{ $parcel->delivery_city }}</td>
                    <td>Rs {{ number_format($parcel->total_charge,0) }}</td>

                    <td>
                        {{ $parcel->delivered_at ? $parcel->delivered_at->format('d M Y') : '-' }}
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center">
                        No Delivered Parcels Found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


   <div id="pendingOrders"
     class="orders-card mt-4 dashboard-section"
     style="display:none;">
     
     <div class="orders-header">
        <h4>Pending Riders</h4>
    </div>

    <div class="table-responsive">

        <table class="table orders-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tracking ID</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>City</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>

            @forelse($pendingOrders as $parcel)

                <tr>
                    <td>#{{ $parcel->id }}</td>
                    <td>{{ $parcel->tracking_id }}</td>
                    <td>{{ $parcel->sender_name }}</td>
                    <td>{{ $parcel->receiver_name }}</td>
                    <td>{{ $parcel->delivery_city }}</td>
                    <td>Rs {{ number_format($parcel->total_charge,0) }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="text-center">
                        No Pending Shipments
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>
<!-- TOP RIDERS -->
<div id="topRiders"
     class="orders-card mt-4 dashboard-section"
     style="display:none;">

    <div class="orders-header">
        <h4>Top Riders</h4>
    </div>

    <div class="table-responsive">
        <table class="table orders-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Rider Name</th>
                    <th>Phone</th>
                    <th>Total Deliveries</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($topRiders as $rider)

                <tr>
                    <td>{{ $rider->id }}</td>
                    <td>{{ $rider->name }}</td>
                    <td>{{ $rider->phone }}</td>
                    <td>{{ $rider->total_deliveries }}</td>
                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No Rider Data Available
                    </td>
                </tr>

            @endforelse

            </tbody>
        </table>
    </div>

</div>


<!-- DAILY BOOKINGS -->
<div id="dailyBookings"
     class="orders-card mt-4 dashboard-section"
     style="display:none;">

    <div class="orders-header">
        <h4>Daily Bookings</h4>
    </div>

    <div class="table-responsive">
        <table class="table orders-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Total Bookings</th>
                    <th>Delivered</th>
                    <th>Pending</th>
                    <th>Revenue</th>
                </tr>
            </thead>

            <tbody>

            @forelse($dailyBookings as $booking)

                <tr>
                    <td>{{ $booking->date }}</td>
                    <td>{{ $booking->total }}</td>
                    <td>{{ $booking->delivered }}</td>
                    <td>{{ $booking->pending }}</td>
                    <td>Rs {{ number_format($booking->revenue) }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No Booking Data Available
                    </td>
                </tr>

            @endforelse

            </tbody>
        </table>
    </div>

</div>
<script>
function showSection(id, btn){

    document.querySelectorAll('.dashboard-section')
    .forEach(section=>{
        section.style.display='none';
    });

    document.getElementById(id).style.display='block';

    document.querySelectorAll('.dashboard-tabs .nav-link')
    .forEach(tab=>{
        tab.classList.remove('active');
    });

    btn.classList.add('active');
}
</script>
@endsection