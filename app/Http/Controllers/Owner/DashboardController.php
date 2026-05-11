<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{


    public function index()
    {
        $owner = Auth::user();

        $propertiesCount = Property::where('owner_id', $owner->id)->count();
        $myProperties = Property::where('owner_id', $owner->id)->get();
        
        $activeBookingsCount = Booking::where('owner_id', $owner->id)
            ->where('status', 'confirmed')->count();
        $pendingBookingsCount = Booking::where('owner_id', $owner->id)
            ->where('status', 'pending')->count();

        $recentBookings = Booking::where('owner_id', $owner->id)
            ->with(['property', 'student'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $totalViews = Property::where('owner_id', $owner->id)->sum('views_count');
        $revenue = Booking::where('owner_id', $owner->id)->where('status', 'confirmed')->sum('total_price');
        $newMessagesCount = 0; // Keeping 0 as there is no message system yet

        return view('owner.dashboard', compact(
            'propertiesCount', 
            'myProperties',
            'activeBookingsCount', 
            'pendingBookingsCount', 
            'recentBookings',
            'totalViews',
            'revenue',
            'newMessagesCount'
        ));
    }
}
