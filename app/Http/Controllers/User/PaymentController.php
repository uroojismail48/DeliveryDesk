<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function show(Parcel $parcel)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ($parcel->payment_status === 'paid') {
            return redirect()
                ->route('user.parcels.show', $parcel->id)
                ->with('info', 'This parcel is already paid.');
        }

        return view('user.payments.show', compact('parcel'));
    }

    public function confirmCod(Parcel $parcel)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Payment::create([
            'parcel_id' => $parcel->id,
            'user_id'   => Auth::id(),
            'amount'    => $parcel->total_charge,
            'method'    => 'cod',
            'status'    => 'pending',
        ]);

        Notification::create([
            'user_id'   => Auth::id(),
            'parcel_id' => $parcel->id,
            'title'     => 'COD Order Confirmed',
            'message'   => "COD confirmed for {$parcel->tracking_id}. Pay Rs {$parcel->total_charge} on delivery.",
            'type'      => 'in_app',
        ]);

        return redirect()
            ->route('user.parcels.show', $parcel->id)
            ->with('success', 'COD confirmed successfully!');
    }

    public function onlineSuccess(Request $request, Parcel $parcel)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Payment::updateOrCreate(
            ['parcel_id' => $parcel->id],
            [
                'user_id'        => Auth::id(),
                'amount'         => $parcel->total_charge,
                'method'         => 'online',
                'status'         => 'paid',
                'transaction_id' => $request->transaction_id ?? 'TXN-' . uniqid(),
                'gateway'        => 'online',
                'paid_at'        => now(),
            ]
        );

        $parcel->update(['payment_status' => 'paid']);

        Notification::create([
            'user_id'   => Auth::id(),
            'parcel_id' => $parcel->id,
            'title'     => 'Payment Successful',
            'message'   => "Payment received for {$parcel->tracking_id}.",
            'type'      => 'in_app',
        ]);

        return redirect()
            ->route('user.parcels.show', $parcel->id)
            ->with('success', 'Payment successful!');
    }

    public function onlineFailed(Parcel $parcel)
    {
        return redirect()
            ->route('user.payment.show', $parcel->id)
            ->withErrors(['error' => 'Payment failed. Try again.']);
    }
}