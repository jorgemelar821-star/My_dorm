<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::where('owner_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('owner.properties.index', compact('properties'));
    }

    public function create(): View
    {
        return view('owner.properties.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProperty($request);
        $validated['owner_id'] = Auth::id();
        $validated['amenities'] = $request->input('amenities', []);
        $validated['images'] = $this->storeImages($request);
        $validated['is_available'] = true;

        Property::create($validated);

        return redirect()
            ->route('owner.properties.index')
            ->with('success', 'Property created successfully.');
    }

    public function edit(Property $property): View
    {
        $this->authorizeOwner($property);

        return view('owner.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeOwner($property);

        $validated = $this->validateProperty($request);
        $validated['amenities'] = $request->input('amenities', []);

        $existingImages = $property->images ?? [];
        $newImages = $this->storeImages($request);
        $validated['images'] = array_values(array_merge($existingImages, $newImages));

        $property->update($validated);

        return redirect()
            ->route('owner.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $this->authorizeOwner($property);

        foreach (($property->images ?? []) as $image) {
            Storage::disk('public')->delete($image);
        }

        $property->delete();

        return redirect()
            ->route('owner.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    private function validateProperty(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'price_per_month' => ['required', 'numeric', 'min:0'],
            'rooms' => ['required', 'integer', 'min:1'],
            'beds' => ['required', 'integer', 'min:1'],
            'bathrooms' => ['required', 'integer', 'min:1'],
            'property_type' => ['required', 'in:shared_room,single_room,apartment,hostel'],
            'amenities' => ['nullable', 'array'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);
    }

    private function storeImages(Request $request): array
    {
        if (! $request->hasFile('images')) {
            return [];
        }

        return collect($request->file('images'))
            ->filter()
            ->map(fn ($image) => $image->store('properties', 'public'))
            ->values()
            ->all();
    }

    private function authorizeOwner(Property $property): void
    {
        abort_unless((int) $property->owner_id === (int) Auth::id(), 403);
    }
}
