<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\type;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Type::create([
            'name' => 'Frontend',
            'slug' => 'frontend',
        ]);

        Type::create([
            'name' => 'Backend',
            'slug' => 'backend',
        ]);

        Type::create([
            'name' => 'Fullstack',
            'slug' => 'fullstack',
        ]);

        Type::create([
            'name' => 'WebDesign',
            'slug' => 'webdesign',
        ]);
    }
}
