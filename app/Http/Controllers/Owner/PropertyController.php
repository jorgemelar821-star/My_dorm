public function validateProperty(Request $request)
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
        'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Max 5MB
        'images' => ['nullable', 'array'],
        'images.csv' => ['nullable', 'string'],
    ]);
}