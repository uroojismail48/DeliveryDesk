<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parcel;

class PaymentController extends Controller
{
    public function index()
    {
        $codPayments = Parcel::where('payment_method', 'COD')->get();

        $onlinePayments = Parcel::where('payment_method', 'Online')->get();

        $pendingPayments = Parcel::where('payment_status', 'Pending')->get();

        return view('admin.payments', compact(
            'codPayments',
            'onlinePayments',
            'pendingPayments'
        ));
    }
}