<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class TestPropertiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find the first owner
        $owner = User::where('role', 'owner')->first();

        if (!$owner) {
            $this->command->error('No owner found in the database. Please create an owner account first.');
            return;
        }

        // Clear existing properties to avoid duplicates
        Property::where('owner_id', $owner->id)->delete();

        $properties = [
            [
                'title' => 'Green View Dormitory near Dhaka University',
                'description' => 'A comfortable and quiet dormitory perfect for students. 5 minutes walk from Dhaka University campus.',
                'address' => 'Nilkhet Road, Dhaka University Area',
                'city' => 'Dhaka',
                'price_per_month' => 4500,
                'rooms' => 1,
                'beds' => 2,
                'bathrooms' => 1,
                'property_type' => 'shared_room',
                'amenities' => ['wifi', 'laundry', 'security'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.8,
            ],
            [
                'title' => 'BUET Engineering Hostel',
                'description' => 'Premium hostel facilities right next to BUET. Ideal for engineering students with high-speed internet.',
                'address' => 'Palashi, BUET Campus',
                'city' => 'Dhaka',
                'price_per_month' => 6000,
                'rooms' => 1,
                'beds' => 1,
                'bathrooms' => 1,
                'property_type' => 'single_room',
                'amenities' => ['wifi', 'ac', 'parking', 'security'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.9,
            ],
            [
                'title' => 'NSU Premium Student Apartments',
                'description' => 'Luxury student living near North South University. Fully furnished apartments with all modern amenities.',
                'address' => 'Block B, Bashundhara R/A, near NSU',
                'city' => 'Dhaka',
                'price_per_month' => 12000,
                'rooms' => 2,
                'beds' => 2,
                'bathrooms' => 2,
                'property_type' => 'apartment',
                'amenities' => ['wifi', 'ac', 'gym', 'parking', 'laundry'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.7,
            ],
            [
                'title' => 'BRAC Scholar Residence',
                'description' => 'A dedicated residence for BRAC University students. Secure environment with study halls.',
                'address' => 'Mohakhali, Near BRAC University',
                'city' => 'Dhaka',
                'price_per_month' => 8500,
                'rooms' => 1,
                'beds' => 1,
                'bathrooms' => 1,
                'property_type' => 'single_room',
                'amenities' => ['wifi', 'ac', 'security', 'study_room'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.6,
            ],
            [
                'title' => 'Chittagong Uni Hills Dorm',
                'description' => 'Scenic and peaceful dorm located near Chittagong University campus. Great for nature lovers.',
                'address' => 'Gate No. 1, Chittagong University',
                'city' => 'Chittagong',
                'price_per_month' => 3500,
                'rooms' => 1,
                'beds' => 4,
                'bathrooms' => 2,
                'property_type' => 'shared_room',
                'amenities' => ['wifi', 'security', 'canteen'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.2,
            ],
            [
                'title' => 'Rajshahi Scholars Inn',
                'description' => 'Clean and affordable student housing near Rajshahi University.',
                'address' => 'Binodpur, Rajshahi University Area',
                'city' => 'Rajshahi',
                'price_per_month' => 3000,
                'rooms' => 1,
                'beds' => 2,
                'bathrooms' => 1,
                'property_type' => 'shared_room',
                'amenities' => ['wifi', 'security'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.4,
            ],
            [
                'title' => 'Dhaka Uni Female Hostel',
                'description' => 'Secure and strict female-only hostel near Dhaka University with excellent food facilities.',
                'address' => 'Azimpur, Dhaka University',
                'city' => 'Dhaka',
                'price_per_month' => 5500,
                'rooms' => 1,
                'beds' => 2,
                'bathrooms' => 1,
                'property_type' => 'shared_room',
                'amenities' => ['wifi', 'security', 'canteen', 'laundry'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.8,
            ],
            [
                'title' => 'Bashundhara Budget Hostel',
                'description' => 'Affordable hostel in Bashundhara, great for NSU and IUB students.',
                'address' => 'Block C, Bashundhara R/A',
                'city' => 'Dhaka',
                'price_per_month' => 4000,
                'rooms' => 1,
                'beds' => 3,
                'bathrooms' => 1,
                'property_type' => 'hostel',
                'amenities' => ['wifi', 'security'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.1,
            ],
            [
                'title' => 'BUET Graduate Apartment',
                'description' => 'Quiet apartment for BUET grad students. Fully furnished.',
                'address' => 'Bakshibazar, near BUET',
                'city' => 'Dhaka',
                'price_per_month' => 15000,
                'rooms' => 2,
                'beds' => 2,
                'bathrooms' => 1,
                'property_type' => 'apartment',
                'amenities' => ['wifi', 'ac', 'kitchen', 'parking'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.5,
            ],
            [
                'title' => 'Mohakhali Executive Dorm',
                'description' => 'Premium dorm for BRAC students with single room setups.',
                'address' => 'Wireless Gate, Mohakhali',
                'city' => 'Dhaka',
                'price_per_month' => 9000,
                'rooms' => 1,
                'beds' => 1,
                'bathrooms' => 1,
                'property_type' => 'single_room',
                'amenities' => ['wifi', 'ac', 'security', 'gym'],
                'images' => [],
                'is_available' => true,
                'rating' => 4.7,
            ],
        ];

        $imageFiles = array_diff(scandir(storage_path('app/public/properties')), ['.', '..', '.gitignore']);
        
        foreach ($properties as $propertyData) {
            $propertyData['owner_id'] = $owner->id;
            
            // Assign a random image if available
            if (!empty($imageFiles)) {
                $randomImage = $imageFiles[array_rand($imageFiles)];
                $propertyData['images'] = ['properties/' . $randomImage];
            }

            Property::create($propertyData);
        }

        $this->command->info('10 Test properties seeded successfully with images for owner: ' . $owner->email);
    }
}
