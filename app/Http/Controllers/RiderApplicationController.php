<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use App\Models\RiderApplication;
use Illuminate\Http\Request;

class RiderApplicationController extends Controller
{
    public function apply()
    {
        return view('apply');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'phone'        => 'required|string|max:20',
            'email'        => 'nullable|email|max:150',
            'cnic'         => 'required|string|max:20',
            'city'         => 'required|string|max:100',
            'vehicle_type' => 'required|string|max:50',
            'vehicle_reg'  => 'required|string|max:50',
            'experience'   => 'nullable|string|max:100',
            'hours'        => 'nullable|string|max:100',
        ]);

        RiderApplication::create($request->validated());

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title'   => 'New Rider Application: ' . $request->name,
                'message' => $request->name . ' from ' . $request->city .
                             ' has applied as a rider. Vehicle: ' . $request->vehicle_type .
                             ' (' . $request->vehicle_reg . ')' .
                             ' | Phone: ' . $request->phone .
                             ($request->email ? ' | Email: ' . $request->email : ''),
                'is_read' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Application submitted successfully.',
        ]);
    }
}