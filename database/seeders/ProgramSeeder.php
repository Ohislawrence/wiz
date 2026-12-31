<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $programs = [
            [
                'title' => 'Smart Start',
                'excerpt' => 'School partnership program integrating STEAM into curriculum for ages 3-18 with labs, competitions, and talent hunts.',
                'description' => 'Smart Start is our flagship school partnership program that integrates STEAM education into the school curriculum for learners aged 3-18. Schools benefit from curriculum integration, full STEAM lab setup, trained instructors, competitions, and talent hunts that transform classrooms into innovation hubs.',
                'highlights' => ['Curriculum Integration', 'STEAM Lab Setup', 'Competitions & Awards'],
                'sort_order' => 0,
            ],
            [
                'title' => 'STEAM Now',
                'excerpt' => 'Holiday camp program for ages 3-18 featuring 10+ modules, free kits, competitions, and certificates.',
                'description' => 'STEAM Now is our holiday camp program for ages 3-18 featuring over 10 hands-on STEAM modules. Participants receive free STEAM kits, take part in competitions, and earn certificates while exploring robotics, coding, AI, and more.',
                'highlights' => ['10+ STEAM Modules', 'Free STEAM Kits', 'Certificates & Awards'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Teacher Training',
                'excerpt' => 'E-learning platform upskilling educators with video lessons, curriculum, mentorship, and certification.',
                'description' => 'Our Teacher Training program is an e-learning platform that upskills educators with video lessons, a free K-12 curriculum, mentorship, and certification. Teachers gain the confidence and skills to deliver effective STEAM lessons, with post-training support and paid internship opportunities.',
                'highlights' => ['Free K-12 Curriculum', 'Post-Training Support', 'Paid Internship'],
                'sort_order' => 2,
            ],
        ];

        foreach ($programs as $data) {
            Program::updateOrCreate(
                ['title' => $data['title']],
                array_merge($data, [
                    'is_published' => true,
                    'user_id' => $user->id,
                ])
            );
        }
    }
}
