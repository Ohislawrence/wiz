<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $products = [
            [
                'name' => 'Chim:bit Robotics Kit',
                'category' => 'chim-bit',
                'price' => 45000,
                'stock' => 20,
                'is_featured' => true,
                'description' => 'Build your own robots with interchangeable bricks. Construct vehicles, machines, and systems, then program them to perform amazing tasks.',
            ],
            [
                'name' => 'STEAM Curriculum',
                'category' => 'curriculum',
                'price' => 25000,
                'stock' => 50,
                'is_featured' => true,
                'description' => 'A standard-based sequence of planned STEAM experiences aligned with objectives for Year 1-5.',
            ],
            [
                'name' => 'STEAM Activity Books',
                'category' => 'activity-books',
                'price' => 8000,
                'stock' => 100,
                'description' => 'Five comprehensive books for primary school covering coding, robotics, animation, AI, mobile app development, and SDGs.',
            ],
            [
                'name' => 'Teachers Guide',
                'category' => 'teachers-guide',
                'price' => 12000,
                'stock' => 60,
                'description' => 'Clear, concise lesson plans and content that any teacher can follow regardless of STEAM experience.',
            ],
            [
                'name' => 'Digital Literacy & Technology Textbooks',
                'category' => 'textbooks',
                'price' => 10000,
                'stock' => 80,
                'description' => 'A series of 5 books for primary and secondary school covering digital literacy and technology concepts.',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_published' => true, 'user_id' => $user->id])
            );
        }
    }
}
