<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Skills
        $skills = [
            // Programming Languages
            ['name' => 'HTML', 'category' => 'programming', 'proficiency' => 90, 'icon' => 'fab fa-html5'],
            ['name' => 'CSS', 'category' => 'programming', 'proficiency' => 85, 'icon' => 'fab fa-css3-alt'],
            ['name' => 'JavaScript', 'category' => 'programming', 'proficiency' => 80, 'icon' => 'fab fa-js'],
            ['name' => 'Python', 'category' => 'programming', 'proficiency' => 80, 'icon' => 'fab fa-python'],
            ['name' => 'Java', 'category' => 'programming', 'proficiency' => 75, 'icon' => 'fab fa-java'],
            ['name' => 'C/C++', 'category' => 'programming', 'proficiency' => 70, 'icon' => 'fas fa-copyright'],
            
            // Design Tools
            ['name' => 'Figma', 'category' => 'design', 'proficiency' => 75, 'icon' => 'fab fa-figma'],
            ['name' => 'Adobe XD', 'category' => 'design', 'proficiency' => 70, 'icon' => 'fas fa-pen-nib'],
            ['name' => 'UI/UX Design', 'category' => 'design', 'proficiency' => 80, 'icon' => 'fas fa-palette'],
            
            // Development Tools
            ['name' => 'Laravel', 'category' => 'tools', 'proficiency' => 75, 'icon' => 'fab fa-laravel'],
            ['name' => 'Git & GitHub', 'category' => 'tools', 'proficiency' => 85, 'icon' => 'fab fa-github'],
            ['name' => 'MySQL', 'category' => 'tools', 'proficiency' => 80, 'icon' => 'fas fa-database'],
            ['name' => 'VS Code', 'category' => 'tools', 'proficiency' => 90, 'icon' => 'fas fa-code'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // Seed Sample Projects
        $projects = [
            [
                'title' => 'E-Commerce Website',
                'description' => 'Website e-commerce modern dengan fitur cart, checkout, dan payment gateway. Menggunakan Laravel untuk backend dan Tailwind CSS untuk styling yang responsive.',
                'category' => 'web',
                'image' => null,
                'demo_url' => 'https://example.com/demo',
                'github_url' => 'https://github.com/raihandarmaputra',
                'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS', 'JavaScript'],
                'is_featured' => true
            ],
            [
                'title' => 'Mobile Banking App Design',
                'description' => 'Design UI/UX untuk aplikasi mobile banking dengan fokus pada user experience yang intuitive dan modern. Prototype dibuat menggunakan Figma.',
                'category' => 'ui-ux',
                'image' => null,
                'demo_url' => 'https://figma.com/example',
                'github_url' => null,
                'technologies' => ['Figma', 'UI Design', 'Prototyping'],
                'is_featured' => true
            ],
            [
                'title' => 'Task Management System',
                'description' => 'Sistem manajemen tugas dengan fitur kanban board, deadline tracking, dan collaboration. Built with modern web technologies.',
                'category' => 'web',
                'image' => null,
                'demo_url' => null,
                'github_url' => 'https://github.com/raihandarmaputra',
                'technologies' => ['React', 'Node.js', 'MongoDB'],
                'is_featured' => true
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}