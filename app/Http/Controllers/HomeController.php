<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // No middleware - allow public access to landing page
    }

    /**
     * Show the application landing page.
     */
    public function index()
    {
        // Get statistics
        $totalProperties = Property::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalStudents = User::where('role', 'student')->count();

        // Get featured properties (available, ordered by rating)
        $featuredProperties = Property::available()
            ->orderBy('rating', 'desc')
            ->limit(6)
            ->get();

        // Initial properties for the main grid (server-side load)
        $initialProperties = Property::available()
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Get wishlist IDs for the logged-in student to avoid N+1 queries in views
        $wishlistPropertyIds = [];
        if (Auth::check() && Auth::user()->isStudent()) {
            $wishlistPropertyIds = Auth::user()->wishlists()->pluck('property_id')->toArray();
        }

        // Get all properties for "View All" link
        $allPropertiesCount = Property::available()->count();

        return view('welcome', compact(
            'totalProperties',
            'totalOwners',
            'totalStudents',
            'featuredProperties',
            'initialProperties',
            'wishlistPropertyIds',
            'allPropertiesCount'
        ));
    }

    public function loadMore(Request $request)
    {
        $offset = $request->input('offset', 6);
        $limit = 6;

        $properties = Property::available()
            ->orderBy('rating', 'desc')
            ->skip($offset)
            ->take($limit)
            ->get();

        $wishlistPropertyIds = [];
        if (Auth::check() && Auth::user()->isStudent()) {
            $wishlistPropertyIds = Auth::user()->wishlists()->pluck('property_id')->toArray();
        }

        $html = view('partials.property-card', compact('properties', 'wishlistPropertyIds'))->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $properties->count() === $limit,
        ]);
    }
}
