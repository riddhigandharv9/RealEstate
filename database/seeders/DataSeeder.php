<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agents = [
            [
                'name' => 'James Wilson',
                'role' => 'Senior Broker',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop',
                'phone' => '+91 98765 43210',
                'email' => 'james.wilson@rentnest.com',
                'experience' => '12+ years in Real Estate',
            ],
            [
                'name' => 'Sarah Anderson',
                'role' => 'Real Estate Agent',
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=400&fit=crop',
                'phone' => '+91 87654 32109',
                'email' => 'sarah.anderson@rentnest.com',
                'experience' => '6+ years in Real Estate',
            ],
            [
                'name' => 'Michael Chen',
                'role' => 'Property Manager',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop',
                'phone' => '+91 76543 21098',
                'email' => 'michael.chen@rentnest.com',
                'experience' => '5+ years in Real Estate',
            ],
            [
                'name' => 'Emily Rodriguez',
                'role' => 'Sales Executive',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop',
                'phone' => '+91 65432 10987',
                'email' => 'emily.rodriguez@rentnest.com',
                'experience' => '7+ years in Real Estate',
            ],
            [
                'name' => 'David Thompson',
                'role' => 'Lead Broker',
                'avatar' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop',
                'phone' => '+91 54321 09876',
                'email' => 'david.thompson@rentnest.com',
                'experience' => '10+ years in Real Estate',
            ],
            [
                'name' => 'Jessica Park',
                'role' => 'Luxury Specialist',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=400&fit=crop',
                'phone' => '+91 43210 98765',
                'email' => 'jessica.park@rentnest.com',
                'experience' => '9+ years in Real Estate',
            ],
        ];

        foreach ($agents as $agentData) {
            \App\Models\Agent::create($agentData);
        }

        $properties = [
            [
                'agent_id' => 1,
                'title' => 'Modern Glass Villa',
                'location' => 'Vesu, Surat',
                'price' => 350000,
                'type' => 'house',
                'rent_or_sale' => 'rent',
                'beds' => 4,
                'baths' => 3,
                'sqft' => 3200,
                'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description' => 'A stunning modern villa featuring floor-to-ceiling glass walls, spacious living areas, and a private pool.',
            ],
            [
                'agent_id' => 2,
                'title' => 'Skyline City Apartment',
                'location' => 'SG Highway, Ahmedabad',
                'price' => 45000,
                'type' => 'apartment',
                'rent_or_sale' => 'rent',
                'beds' => 2,
                'baths' => 2,
                'sqft' => 1400,
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description' => 'Enjoy city life in this modern apartment with incredible views of the Ahmedabad skyline.',
            ],
            [
                'agent_id' => 3,
                'title' => 'Creative Studio Workspace',
                'location' => 'BKC, Mumbai',
                'price' => 150000,
                'type' => 'commercial',
                'rent_or_sale' => 'rent',
                'sqft' => 900,
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description' => 'An open, bright workspace perfect for creative agencies or tech startups in the heart of Mumbai.',
            ],
            [
                'agent_id' => 4,
                'title' => 'Cozy Suburban Cottage',
                'location' => 'Bopal, Ahmedabad',
                'price' => 65000,
                'type' => 'house',
                'rent_or_sale' => 'rent',
                'beds' => 3,
                'baths' => 2,
                'sqft' => 1800,
                'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description' => 'A charming cottage in a quiet suburban neighborhood, featuring a beautiful garden and modern interior.',
            ],
            [
                'agent_id' => 5,
                'title' => 'Luxury Penthouse Suite',
                'location' => 'Andheri West, Mumbai',
                'price' => 280000,
                'type' => 'apartment',
                'rent_or_sale' => 'rent',
                'beds' => 3,
                'baths' => 4,
                'sqft' => 2800,
                'image' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=800&q=80',
                'description' => 'The ultimate in luxury living, this penthouse offers panoramic ocean views and bespoke finishes throughout.',
            ],
            [
                'agent_id' => 6,
                'title' => 'Modern Tech Office Space',
                'location' => 'Adajan, Surat',
                'price' => 95000,
                'type' => 'commercial',
                'rent_or_sale' => 'rent',
                'sqft' => 2100,
                'image' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description' => 'State-of-the-art office space designed for high-performance teams, located in a prime business district.',
            ],
        ];

        foreach ($properties as $propertyData) {
            \App\Models\Property::create($propertyData);
        }
    }
}
