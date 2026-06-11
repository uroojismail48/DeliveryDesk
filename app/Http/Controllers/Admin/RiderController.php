<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rider;
use App\Models\Parcel;
use Illuminate\Http\Request;

class RiderController extends Controller
{

    public function riders()
    {
        $riders = Rider::all();

        return view('admin.riders', compact('riders'));
    }

    
    public function details($id)
    {
        $rider = Rider::findOrFail($id);

        return view('admin.rider_details', compact('rider'));
    }

    
    public function assign($id)
    {
        $rider = Rider::findOrFail($id);

        $parcels = Parcel::all();

        return view('admin.assign_parcel', compact('rider', 'parcels'));
    }

    public function assignStore(Request $request)
    {
        $request->validate([
            'rider_id' => 'required',
            'parcel_id' => 'required',
        ]);

        $parcel = Parcel::findOrFail($request->parcel_id);

        $parcel->rider_id = $request->rider_id;
        $parcel->status = 'Assigned';
        $parcel->save();

        return redirect()
            ->route('admin.riders')
            ->with('success', 'Parcel Assigned Successfully');
    }

  
    public function salary($id)
    {
        $rider = Rider::findOrFail($id);

        return view('admin.rider_salary', compact('rider'));
    }
}