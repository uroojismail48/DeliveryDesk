<?php
 
namespace App\Http\Controllers\User;
 
use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Invoice;
use App\Models\Notification;
use App\Services\DeliveryChargesCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
class ParcelController extends Controller
{
    public function __construct(private DeliveryChargesCalculator $calculator)
    {
     
    }
 
    
    public function create()
    {
        return view('user.parcels.create');
    }

    public function calculateCharges(Request $request)
    {
        $request->validate([
            'from_city'     => 'required|string',
            'to_city'       => 'required|string',
            'delivery_type' => 'required|in:normal,express,same_day',
            'weight'        => 'required|numeric|min:0.1',
            'is_fragile'    => 'boolean',
        ]);
 
        $charges = $this->calculator->calculate(
            $request->from_city,
            $request->to_city,
            $request->delivery_type,
            (float) $request->weight,
            (bool)  ($request->is_fragile ?? false)
        );
 
        return response()->json($charges);
    }
 
   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_name'      => 'required|string|max:100',
            'sender_phone'     => 'required|string|max:20',
            'pickup_address'   => 'required|string',
            'pickup_city'      => 'required|string',
            'receiver_name'    => 'required|string|max:100',
            'receiver_phone'   => 'required|string|max:20',
            'delivery_address' => 'required|string',
            'delivery_city'    => 'required|string',
            'parcel_type'      => 'required|in:document,electronics,clothes,fragile',
            'weight'           => 'required|numeric|min:0.1',
            'length'           => 'nullable|numeric',
            'width'            => 'nullable|numeric',
            'height'           => 'nullable|numeric',
            'description'      => 'nullable|string',
            'is_fragile'       => 'nullable|boolean',
            'delivery_type'    => 'required|in:normal,express,same_day',
            'payment_method'   => 'required|in:online,cod',
        ]);
 
        $charges = $this->calculator->calculate(
            $validated['pickup_city'],
            $validated['delivery_city'],
            $validated['delivery_type'],
            (float) $validated['weight'],
            (bool)  ($request->is_fragile ?? false)
        );
 
        DB::beginTransaction();
        try {
            $parcel = Parcel::create([
                ...$validated,
                'user_id'        => Auth::id(),
                'is_fragile'     => $request->boolean('is_fragile'),
                'base_charge'    => $charges['base_charge'],
                'weight_charge'  => $charges['weight_charge'],
                'type_surcharge' => $charges['type_surcharge'],
                'total_charge'   => $charges['total_charge'],
                'status'         => 'pending',
                'payment_status' => 'pending',
            ]);
 
            Invoice::create([
                'parcel_id' => $parcel->id,
                'user_id'   => Auth::id(),
                'subtotal'  => $charges['total_charge'],
                'tax'       => 0,
                'total'     => $charges['total_charge'],
            ]);
 
            Notification::create([
                'user_id'   => Auth::id(),
                'parcel_id' => $parcel->id,
                'title'     => 'Parcel Booked Successfully!',
                'message'   => "Your parcel ({$parcel->tracking_id}) has been booked. We will notify you once it is picked up.",
                'type'      => 'in_app',
            ]);
 
            DB::commit();
 
            if ($validated['payment_method'] === 'online') {
                return redirect()->route('user.payment.show', $parcel->id)
                    ->with('success', 'Parcel booked! Please complete the payment.');
            }
 
            return redirect()->route('user.parcels.show', $parcel->id)
                ->with('success', "Parcel booked! Tracking ID: {$parcel->tracking_id}");
 
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Booking failed: ' . $e->getMessage()])->withInput();
        }
    }
 

    public function show(Parcel $parcel)
    {
        abort_unless($parcel->user_id === Auth::id(), 403);
        $parcel->load(['trackings', 'payment', 'invoice', 'user']);
        return view('user.parcels.show', compact('parcel'));
    }
 
    public function index(Request $request)
    {
        $query = Parcel::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc');
 
        if ($request->status) {
            $query->where('status', $request->status);
        }
 
        $parcels = $query->paginate(10);
        return view('user.parcels.index', compact('parcels'));
    }
 
    public function track(Request $request)
    {
        $trackingId = $request->tracking_id;
        $parcel = null;
 
        if ($trackingId) {
            $parcel = Parcel::with(['trackings', 'user'])
                ->where('tracking_id', $trackingId)
                ->first();
        }
 
        return view('user.parcels.track', compact('parcel', 'trackingId'));
    }
 
   
    public function cancel(Request $request, Parcel $parcel)
    {
        abort_unless($parcel->user_id === Auth::id(), 403);
 
        if (!in_array($parcel->status, ['pending', 'confirmed'])) {
            return back()->withErrors(['error' => 'Parcel cannot be cancelled at this stage.']);
        }
 
        $parcel->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $request->reason ?? 'Cancelled by customer',
        ]);
 
        Notification::create([
            'user_id'   => $parcel->user_id,
            'parcel_id' => $parcel->id,
            'title'     => 'Parcel Cancelled',
            'message'   => "Your parcel ({$parcel->tracking_id}) has been cancelled.",
            'type'      => 'in_app',
        ]);
 
        return redirect()->route('user.parcels.index')
            ->with('success', 'Parcel cancelled successfully.');
    }
}