<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Skill;
use App\Models\ContactMessage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create sample projects
        $projects = [
            [
                'title' => 'E-commerce Website',
                'description' => 'A fully responsive e-commerce website built with React and Node.js',
                'image' => 'projects/ecommerce.jpg',
                'demo_url' => 'https://ecommerce-demo.example.com',
                'github_url' => 'https://github.com/username/ecommerce',
                'technologies' => ['React', 'Node.js', 'MongoDB', 'Express'],
                'is_featured' => true,
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Task Management App',
                'description' => 'A task management application with real-time updates',
                'image' => 'projects/taskapp.jpg',
                'demo_url' => 'https://taskapp-demo.example.com',
                'github_url' => 'https://github.com/username/taskapp',
                'technologies' => ['Vue.js', 'Laravel', 'MySQL', 'WebSockets'],
                'is_featured' => true,
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Portfolio Website',
                'description' => 'Personal portfolio website to showcase my work and skills',
                'image' => 'projects/portfolio.jpg',
                'demo_url' => 'https://portfolio-demo.example.com',
                'github_url' => 'https://github.com/username/portfolio',
                'technologies' => ['React', 'Tailwind CSS', 'Laravel', 'MySQL'],
                'is_featured' => true,
                'is_visible' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($projects as $projectData) {
            Project::create($projectData);
        }

        // Create sample skills
        $skills = [
            ['name' => 'HTML5', 'category' => 'frontend', 'proficiency' => 90, 'icon' => 'html5', 'color' => '#E34F26', 'sort_order' => 1],
            ['name' => 'CSS3', 'category' => 'frontend', 'proficiency' => 85, 'icon' => 'css3', 'color' => '#1572B6', 'sort_order' => 2],
            ['name' => 'JavaScript', 'category' => 'frontend', 'proficiency' => 80, 'icon' => 'javascript', 'color' => '#F7DF1E', 'sort_order' => 3],
            ['name' => 'React', 'category' => 'frontend', 'proficiency' => 85, 'icon' => 'react', 'color' => '#61DAFB', 'sort_order' => 4],
            ['name' => 'Vue.js', 'category' => 'frontend', 'proficiency' => 75, 'icon' => 'vuejs', 'color' => '#4FC08D', 'sort_order' => 5],
            ['name' => 'PHP', 'category' => 'backend', 'proficiency' => 85, 'icon' => 'php', 'color' => '#777BB4', 'sort_order' => 6],
            ['name' => 'Laravel', 'category' => 'backend', 'proficiency' => 80, 'icon' => 'laravel', 'color' => '#FF2D20', 'sort_order' => 7],
            ['name' => 'Node.js', 'category' => 'backend', 'proficiency' => 75, 'icon' => 'nodejs', 'color' => '#339933', 'sort_order' => 8],
            ['name' => 'MySQL', 'category' => 'database', 'proficiency' => 80, 'icon' => 'mysql', 'color' => '#4479A1', 'sort_order' => 9],
            ['name' => 'MongoDB', 'category' => 'database', 'proficiency' => 70, 'icon' => 'mongodb', 'color' => '#47A248', 'sort_order' => 10],
            ['name' => 'Git', 'category' => 'tools', 'proficiency' => 85, 'icon' => 'git', 'color' => '#F05032', 'sort_order' => 11],
            ['name' => 'Docker', 'category' => 'devops', 'proficiency' => 70, 'icon' => 'docker', 'color' => '#2496ED', 'sort_order' => 12],
        ];

        foreach ($skills as $skillData) {
            Skill::create($skillData);
        }

        // Create sample contact messages
        $messages = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'subject' => 'Project Collaboration',
                'message' => 'I would like to discuss a potential project collaboration with you.',
                'ip_address' => '192.168.1.1',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'subject' => 'Job Opportunity',
                'message' => 'We have an opening that matches your skills. Would you be interested?',
                'ip_address' => '192.168.1.2',
            ],
        ];

        foreach ($messages as $messageData) {
            ContactMessage::create($messageData);
        }
    }
}
