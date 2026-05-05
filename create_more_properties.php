<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Property;
use App\Models\PropertyImage;

$images = ['prop6.jpg', 'prop7.jpg', 'prop8.jpg', 'prop9.jpg', 'prop10.jpg'];

$newProperties = [
    [
        'title' => 'Luxury Downtown Penthouse',
        'description' => 'Spectacular views from this modern downtown penthouse. Features include floor-to-ceiling windows, smart home technology, and premium finishes.',
        'price' => 125000,
        'location' => 'Marine Drive',
        'city' => 'Mumbai',
        'state' => 'Maharashtra',
        'property_type' => 'sale',
        'bedrooms' => 3,
        'bathrooms' => 3,
        'area' => 2400,
        'status' => 'available',
        'featured' => 1,
        'user_id' => 1,
    ],
    [
        'title' => 'Tranquil Suburban Villa',
        'description' => 'Peaceful family living in a quiet suburban neighborhood. This villa boasts a large garden, private pool, and spacious open-plan living areas.',
        'price' => 85000,
        'location' => 'Whitefield',
        'city' => 'Bangalore',
        'state' => 'Karnataka',
        'property_type' => 'sale',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'area' => 3200,
        'status' => 'available',
        'featured' => 1,
        'user_id' => 1,
    ],
    [
        'title' => 'Modern Tech Park Office',
        'description' => 'Prime commercial space in the heart of the tech district. Ready for immediate move-in with high-speed internet infrastructure and modern amenities.',
        'price' => 250000,
        'location' => 'Cyber City',
        'city' => 'Gurgaon',
        'state' => 'Haryana',
        'property_type' => 'rent',
        'bedrooms' => 0,
        'bathrooms' => 2,
        'area' => 5000,
        'status' => 'available',
        'featured' => 0,
        'user_id' => 2,
    ],
    [
        'title' => 'Cozy Heritage Home',
        'description' => 'Beautifully restored heritage property combining historic charm with modern comfort. Features original woodwork and a stunning courtyard.',
        'price' => 65000,
        'location' => 'Fort Kochi',
        'city' => 'Kochi',
        'state' => 'Kerala',
        'property_type' => 'rent',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'area' => 1800,
        'status' => 'available',
        'featured' => 0,
        'user_id' => 2,
    ],
    [
        'title' => 'Sea View Apartment',
        'description' => 'Wake up to the sound of waves in this stunning beachfront apartment. Features a wrap-around balcony, modern kitchen, and resort-style amenities.',
        'price' => 95000,
        'location' => 'ECR',
        'city' => 'Chennai',
        'state' => 'Tamil Nadu',
        'property_type' => 'sale',
        'bedrooms' => 2,
        'bathrooms' => 2,
        'area' => 1500,
        'status' => 'available',
        'featured' => 1,
        'user_id' => 1,
    ]
];

foreach ($newProperties as $index => $propData) {
    $property = Property::create($propData);
    
    PropertyImage::create([
        'property_id' => $property->id,
        'image_path' => '/upload/properties/' . $images[$index]
    ]);
}

echo "Created 5 new properties with unique images!\n";
