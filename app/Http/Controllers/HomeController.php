<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    private const LANDING_IMAGES = [
        'images/landing/featured-dorm.jpg',
        'images/landing/elite-hostel.jpg',
        'images/landing/queens-court.jpg',
        'images/landing/campus-view.jpg',
    ];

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
            ->with('owner')
            ->orderBy('rating', 'desc')
            ->limit(6)
            ->get();

        // Initial properties for the main grid (server-side load)
        $initialProperties = Property::available()
            ->with('owner')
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
        $landingProperties = $featuredProperties->isNotEmpty()
            ? $featuredProperties->take(4)->values()
            : $initialProperties->take(4)->values();
        $cityStats = $this->landingCityStats();

        return view('welcome', compact(
            'totalProperties',
            'totalOwners',
            'totalStudents',
            'featuredProperties',
            'initialProperties',
            'wishlistPropertyIds',
            'allPropertiesCount',
            'landingProperties',
            'cityStats'
        ));
    }

    public function cityProperties(string $city)
    {
        $total = Property::available()
            ->whereRaw('LOWER(city) = ?', [strtolower($city)])
            ->count();
        $properties = $this->propertiesForCity($city, 6);

        return response()->json([
            'city' => $city,
            'count' => $total,
            'search_url' => route('student.search', ['city' => $city]),
            'properties' => $properties
                ->values()
                ->map(fn (Property $property, int $index) => $this->landingPropertyPayload($property, $index))
                ->all(),
        ]);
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

    private function landingCityStats(): array
    {
        return collect($this->majorCities())->mapWithKeys(function (array $meta, string $city) {
            $properties = $this->propertiesForCity($city, 3);
            $count = Property::available()
                ->whereRaw('LOWER(city) = ?', [strtolower($city)])
                ->count();

            $areaCount = Property::available()
                ->whereRaw('LOWER(city) = ?', [strtolower($city)])
                ->distinct('address')
                ->count('address');

            return [
                $city => array_merge($meta, [
                    'dorms' => number_format($count),
                    'institutions' => number_format($areaCount),
                    'available_count' => $count,
                    'search_url' => route('student.search', ['city' => $city]),
                    'properties' => $properties
                        ->values()
                        ->map(fn (Property $property, int $index) => $this->landingPropertyPayload($property, $index))
                        ->all(),
                ]),
            ];
        })->all();
    }

    private function propertiesForCity(string $city, int $limit)
    {
        return Property::available()
            ->with('owner')
            ->whereRaw('LOWER(city) = ?', [strtolower($city)])
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->latest()
            ->limit($limit)
            ->get();
    }

    private function landingPropertyPayload(Property $property, int $index = 0): array
    {
        $images = is_array($property->images) ? $property->images : [];
        $image = count($images) > 0
            ? asset('storage/' . $images[0])
            : asset(self::LANDING_IMAGES[$index % count(self::LANDING_IMAGES)]);

        return [
            'id' => $property->id,
            'title' => $property->title,
            'location' => $property->address ?: $property->city,
            'city' => $property->city,
            'price' => number_format((float) $property->price_per_month),
            'rating' => number_format((float) $property->rating, 1),
            'reviews' => max(0, (int) ($property->reviews_count ?? 0)) . ' reviews',
            'badge' => $property->is_featured ? 'Premium' : ucfirst(str_replace('_', ' ', $property->property_type)),
            'image' => $image,
            'url' => route('student.properties.show', $property),
        ];
    }

    private function majorCities(): array
    {
        return [
            'Dhaka' => [
                'subtitle' => 'Live availability in the capital',
                'copy' => 'Direct access near Dhaka University, BUET, NSU, BRAC, and more.',
            ],
            'Chittagong' => [
                'subtitle' => 'Hill campus and port-city housing',
                'copy' => 'Student stays near Chittagong University, CUET, medical colleges, and coaching hubs.',
            ],
            'Sylhet' => [
                'subtitle' => 'Verified dorms around key campuses',
                'copy' => 'Options near SUST, MC College, and private university zones.',
            ],
            'Rajshahi' => [
                'subtitle' => 'Affordable student neighborhoods',
                'copy' => 'Coverage around Rajshahi University, RUET, and medical college areas.',
            ],
            'Khulna' => [
                'subtitle' => 'Smart options near southern campuses',
                'copy' => 'Housing near KUET, Khulna University, and central academic zones.',
            ],
            'Barisal' => [
                'subtitle' => 'Simple housing discovery for students',
                'copy' => 'Verified hostels and shared flats near colleges and training centers.',
            ],
            'Rangpur' => [
                'subtitle' => 'Northern campus coverage',
                'copy' => 'Dorms around Begum Rokeya University, medical college, and nearby student areas.',
            ],
            'Mymensingh' => [
                'subtitle' => 'Homes near major education corridors',
                'copy' => 'Listings near Bangladesh Agricultural University and medical college zones.',
            ],
            'Comilla' => [
                'subtitle' => 'Fast search for local student stays',
                'copy' => 'Find hostels near Comilla University and city college areas.',
            ],
            'Gazipur' => [
                'subtitle' => 'Growing student housing supply',
                'copy' => 'Options near national university, engineering, and private campus clusters.',
            ],
            'Narayanganj' => [
                'subtitle' => 'Commuter-friendly housing options',
                'copy' => 'Shared rooms and hostels close to transport, colleges, and training centers.',
            ],
            "Cox's Bazar" => [
                'subtitle' => 'Coastal student accommodation',
                'copy' => 'Dorms, flats, and small hostels for students around local institutions.',
            ],
        ];
    }
}
