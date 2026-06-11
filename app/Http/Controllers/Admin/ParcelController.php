<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use Illuminate\Http\Request;

class ParcelController extends Controller
{
    public function paracels()
    {
        $parcels = Parcel::all();

        return view('admin.parcels', compact('parcels'));
    }

    public function edit($id)
    {
        $parcel = Parcel::findOrFail($id);

        return view('admin.edit_parcel', compact('parcel'));
    }

    public function update(Request $request, $id)
    {
        $parcel = Parcel::findOrFail($id);

        $parcel->status = $request->status;
        $parcel->save();

        return redirect()->route('admin.parcels')
            ->with('success', 'Parcel Updated Successfully');
    }
}