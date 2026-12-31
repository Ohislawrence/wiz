<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $testimonials = [
            [
                'name' => 'Mrs. Adebayo',
                'role' => 'Head Teacher, Gracefield Schools',
                'content' => 'Wiz STEAM transformed how our students learn. They are more curious, confident, and creative since we started the program.',
                'link' => 'https://example.com/school',
                'sort_order' => 0,
            ],
            [
                'name' => 'Mr. Emeka',
                'role' => 'Parent',
                'content' => 'My son looks forward to every STEAM Now session. The hands-on robotics activities have sparked a real passion for engineering.',
                'link' => 'https://example.com/parent',
                'sort_order' => 1,
            ],
            [
                'name' => 'Ms. Chidinma',
                'role' => 'STEAM Educator',
                'content' => 'The teacher training gave me the confidence and resources to deliver engaging lessons. Highly recommended for every educator.',
                'link' => 'https://example.com/educator',
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, [
                    'is_published' => true,
                    'user_id' => $user->id,
                ])
            );
        }
    }
}
