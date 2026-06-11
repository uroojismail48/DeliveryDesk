<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Rider;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Parcel::count();

        $deliveredParcels = Parcel::where('status', 'delivered')->count();

        $pendingShipments = Parcel::where('status', 'pending')->count();

        $orders = Parcel::latest()->get();

        $deliveredOrders = Parcel::where('status', 'delivered')
                                ->latest()
                                ->get();

        $pendingOrders = Parcel::where('status', 'pending')
                              ->latest()
                              ->get();

        $topRiders = Rider::orderBy('total_deliveries', 'desc')
                         ->take(10)
                         ->get();

        
        $dailyBookings = collect([]);

        return view('admin.dashboard', compact(
            'totalOrders',
            'deliveredParcels',
            'pendingShipments',
            'orders',
            'deliveredOrders',
            'pendingOrders',
            'topRiders',
            'dailyBookings'
        ));
    }
    

public function agents()
{
    $agents = User::where('role', 'agent')
        ->latest()
        ->get();

    return view('admin.agents', compact('agents'));
}

public function deleteAgent($id)
{
    User::findOrFail($id)->delete();
    return redirect()->route('admin.agents')->with('success', 'Agent deleted.');
}

public function agentCustomers($id)
{
    $agent     = User::findOrFail($id);
    $customers = User::where('referred_by', $id)
                     ->orWhere('agent_id', $id)
                     ->get();

    return view('agent.customers', compact('agent', 'customers'));
}

}         