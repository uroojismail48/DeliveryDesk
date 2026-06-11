<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Parcel;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    
    public function show(Parcel $parcel)
    {
    
        if ($parcel->user_id != Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $invoice = Invoice::where('parcel_id', $parcel->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('user.invoices.show', compact('invoice', 'parcel'));
    }

   
    public function download(Parcel $parcel)
    {
      
        if ($parcel->user_id != Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $invoice = Invoice::where('parcel_id', $parcel->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

      
        $parcel->loadMissing(['user']);

        $pdf = Pdf::loadView(
            'user.invoices.pdf',
            compact('invoice', 'parcel')
        );

        return $pdf->download(
            'Invoice-' . $invoice->invoice_number . '.pdf'
        );
    }
}