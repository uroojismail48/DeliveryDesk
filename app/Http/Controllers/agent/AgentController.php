<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parcel;
use App\Models\User;
use App\Models\Rider;



class AgentController extends Controller
{
    public function dashboard($status = null)
    {
        $totalParcels = Parcel::count();

        $pendingParcels = Parcel::where('status', 'Pending')->count();

        $pickedParcels = Parcel::where('status', 'Picked Up')->count();

        $deliveredParcels = Parcel::where('status', 'Delivered')->count();

        $parcels = $status
            ? Parcel::where('status', $status)->latest()->get()
            : Parcel::latest()->get();

        return view('agent.dashboard', compact(
            'totalParcels',
            'pendingParcels',
            'pickedParcels',
            'deliveredParcels',
            'parcels'
        ));
    }

    public function parcels()
    {
        $parcels = Parcel::latest()->get();

        return view('agent.parcels', compact('parcels'));
    }

    public function show($id)
    {
        $parcel = Parcel::findOrFail($id);

        return view('agent.parcel-show', compact('parcel'));
    }

    public function excel($id)
    {
        $parcel = Parcel::findOrFail($id);

        $filename = 'parcel_' . $parcel->tracking_id . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($parcel) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Tracking ID',
                'Sender',
                'Receiver',
                'Phone',
                'Status'
            ]);

            fputcsv($file, [
                $parcel->tracking_id,
                $parcel->sender_name,
                $parcel->receiver_name,
                $parcel->receiver_phone,
                $parcel->status
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

 
// Yeh hona chahiye
public function customers(Request $request)
{
    $search = $request->search;

    $customers = User::when($search, function ($query) use ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
    })->latest()->paginate(10); 
    return view('agent.customers', compact('customers'));
}


public function customerDetails($id)
{
    $customer = User::findOrFail($id);

    $parcels = Parcel::where('user_id', $id)
        ->latest()
        ->take(10)
        ->get();

    return view('agent.customer-details', compact(
        'customer',
        'parcels'
    ));
}
public function customerExcel($id)
{
    $customer = User::findOrFail($id);

    $filename = 'customer_'.$customer->id.'.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=$filename",
    ];

    $callback = function () use ($customer) {

        $file = fopen('php://output', 'w');

        fputcsv($file, [
            'ID',
            'Name',
            'Phone',
            'Email'
        ]);

        fputcsv($file, [
            $customer->id,
            $customer->name,
            $customer->phone,
            $customer->email
        ]);

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
public function assignParcel($id)
{
    $rider = Rider::findOrFail($id);

    $parcels = Parcel::latest()->get();

    return view('agent.assign-parcel', compact(
        'rider',
        'parcels'
    ));
}
public function storeAssignParcel(Request $request, $id)
{
    $parcel = Parcel::findOrFail($request->parcel_id);

    $parcel->rider_id = $id;
    $parcel->status = 'Assigned';

    $parcel->save();

    return redirect()->back()
        ->with('success', 'Parcel Assigned Successfully');
}



public function riders()
{
    $riders = Rider::latest()->get();

    return view('agent.riders', compact('riders'));
}
public function payments()
{
    $codPayments = Parcel::where('payment_method', 'COD')->get();

    $onlinePayments = Parcel::where('payment_method', 'Online')->get();

    $pendingPayments = Parcel::where('payment_status', 'Pending')->get();

    return view('agent.payments', compact(
        'codPayments',
        'onlinePayments',
        'pendingPayments'
    ));
}

public function storeAgent(Request $request)
{
    $request->validate([
        'name'     => 'required',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone ?? '',
        'password' => bcrypt($request->password),
        'role'     => 'agent',
    ]);

    return redirect()->route('admin.agents')
        ->with('success', 'Agent Added Successfully');
}

}