<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function customers()
    {
        $customers = User::all();

        return view('admin.customers', compact('customers'));
    }
    public function details($id)
{
    $customer = User::findOrFail($id);

    return view('admin.customer_details', compact('customer'));
}

public function history($id)
{
    $customer = User::findOrFail($id);

    return view('admin.customer_history', compact('customer'));
}
}