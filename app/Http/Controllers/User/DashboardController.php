<?php
 
namespace App\Http\Controllers\User;
 
use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
 
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
 
        $stats = [
            'total'      => Parcel::where('user_id', $user->id)->count(),
            'pending'    => Parcel::where('user_id', $user->id)->where('status', 'pending')->count(),
            'delivered'  => Parcel::where('user_id', $user->id)->where('status', 'delivered')->count(),
            'in_transit' => Parcel::where('user_id', $user->id)->whereIn('status', ['in_transit', 'out_for_delivery'])->count(),
        ];
 
        $recentParcels = Parcel::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
 
        $notifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
 
        return view('user.dashboard', compact('stats', 'recentParcels', 'notifications'));
    }
}