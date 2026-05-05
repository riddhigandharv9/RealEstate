<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Agent;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Wishlist;
use App\Models\Inquiry;
use App\Models\PropertyVisit;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (5 users)
        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $users[] = User::create([
                'name' => "User {$i}",
                'email' => "user{$i}@example.com",
                'password' => Hash::make('password'),
                'phone' => "123456789{$i}",
                'role' => $i === 1 ? 'admin' : ($i === 2 ? 'agent' : 'buyer'),
            ]);
        }

        // 2. Seed Agents (5 agents)
        foreach ($users as $index => $user) {
            Agent::create([
                'user_id' => $user->id,
                'bio' => "Experienced agent {$user->name}",
                'experience' => 5 + $index,
                'rating' => 4.5,
                'total_properties' => 10,
            ]);
        }

        // 3. Seed Properties (5 properties)
        $properties = [];
        for ($i = 1; $i <= 5; $i++) {
            $properties[] = Property::create([
                'user_id' => $users[$i - 1]->id,
                'title' => "Beautiful Property {$i}",
                'description' => "Spacious living area and great location for property {$i}",
                'price' => 150000 + ($i * 10000),
                'location' => "123 Main St, Block {$i}",
                'city' => "New York",
                'state' => "NY",
                'property_type' => $i % 2 === 0 ? 'rent' : 'sale',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 1500 + ($i * 100),
                'status' => 'available',
                'featured' => $i === 1,
            ]);
        }

        // 4. Seed Property Images (5 images)
        foreach ($properties as $index => $property) {
            PropertyImage::create([
                'property_id' => $property->id,
                'image_path' => "images/property_{$property->id}.jpg",
            ]);
        }

        // 5. Seed Wishlists (5 items)
        foreach ($properties as $index => $property) {
            Wishlist::create([
                'user_id' => $users[0]->id, // User 1 favorites all properties
                'property_id' => $property->id,
            ]);
        }

        // 6. Seed Inquiries (5 inquiries)
        foreach ($properties as $index => $property) {
            Inquiry::create([
                'user_id' => $users[1]->id,
                'property_id' => $property->id,
                'name' => "Inquirer {$index}",
                'email' => "inquirer{$index}@example.com",
                'message' => "I am interested in Property {$property->id}",
            ]);
        }

        // 7. Seed Property Visits (5 visits)
        foreach ($properties as $index => $property) {
            PropertyVisit::create([
                'user_id' => $users[2]->id,
                'property_id' => $property->id,
                'visit_date' => now()->addDays($index + 1)->toDateString(),
                'status' => 'pending',
            ]);
        }
    }
}
