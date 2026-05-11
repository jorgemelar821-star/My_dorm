<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Property $property)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('property_id', $property->id)
            ->first();

        if ($wishlist) {
            // Remove from wishlist
            $wishlist->delete();
            return response()->json(['success' => true, 'action' => 'removed']);
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => Auth::id(),
                'property_id' => $property->id,
            ]);
            return response()->json(['success' => true, 'action' => 'added']);
        }
    }

    public function index()
    {
        $properties = Auth::user()->wishlistProperties;
        return view('student.wishlist.index', compact('properties'));
    }
}
