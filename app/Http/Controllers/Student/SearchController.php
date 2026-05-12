<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Property;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Search properties
     */
    public function index(Request $request)
    {
        $location = $request->input('location', $request->input('city'));

        $properties = Property::available()
            ->with('owner')
            ->when(filled($location), function ($q) use ($location) {
                $q->where(function ($subQ) use ($location) {
                    $subQ->where('city', 'like', "%{$location}%")
                         ->orWhere('address', 'like', "%{$location}%");
                });
            })
            ->when($request->filled('min_price'), fn($q) => $q->where('price_per_month', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn($q) => $q->where('price_per_month', '<=', $request->max_price))
            ->when($request->filled('property_type'), fn($q) => $q->where('property_type', $request->property_type))
            ->when($request->filled('rooms'), fn($q) => $q->where('rooms', '>=', $request->rooms))
            ->paginate(12)
            ->withQueryString();

        $wishlistPropertyIds = [];
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isStudent()) {
            $wishlistPropertyIds = \Illuminate\Support\Facades\Auth::user()->wishlists()->pluck('property_id')->toArray();
        }

        return view('student.search', compact('properties', 'wishlistPropertyIds'));
    }

    /**
     * Show property details
     */
    public function show(Property $property)
    {
        $property->load('owner');

        $similarProperties = Property::available()
            ->where('city', $property->city)
            ->where('id', '!=', $property->id)
            ->limit(4)
            ->get();

        $wishlistPropertyIds = [];
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isStudent()) {
            $wishlistPropertyIds = \Illuminate\Support\Facades\Auth::user()->wishlists()->pluck('property_id')->toArray();
        }

        return view('student.property-detail', compact('property', 'similarProperties', 'wishlistPropertyIds'));
    }

    /**
     * Compare selected properties
     */
    public function compare(Request $request)
    {
        $propertyIds = array_filter(explode(',', $request->query('ids', '')));

        if (count($propertyIds) < 2) {
            return redirect()->route('student.search')
                ->with('error', 'Please select at least 2 properties to compare.');
        }

        $properties = Property::whereIn('id', $propertyIds)->get();

        if ($properties->count() < 2) {
            return redirect()->route('student.search')
                ->with('error', 'Some selected properties could not be found.');
        }

        $wishlistPropertyIds = [];
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isStudent()) {
            $wishlistPropertyIds = \Illuminate\Support\Facades\Auth::user()->wishlists()->pluck('property_id')->toArray();
        }

        return view('student.compare', compact('properties', 'wishlistPropertyIds'));
    }
}
