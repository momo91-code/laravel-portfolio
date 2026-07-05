<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            Project::create([
                'title' => fake()->sentence(3),
                'description' => fake()->paragraph,
                'github_link' => fake()->url(),
                'image' => fake()->imageURL(600, 400, 'technology'),
            ]);
        }
    }
}
