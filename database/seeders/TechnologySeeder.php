<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Technology;
use Faker\Generator as Faker;

class TechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $technologies = [
            'HTML',
            'CSS',
            'Javascript',
            'React',
            'MySQL',
            'Express',
            'Node',
            'PHP'
        ];

        foreach ($technologies as $technology) {
            $newTechnology = new Technology();
            $newTechnology->name = $technology;
            $newTechnology->color = $faker->hexColor();

            $newTechnology->save();
        }


        /*
        Technology::create(['name' => 'HTML', 'slug' => 'html']);
        Technology::create(['name' => 'CSS', 'slug' => 'css']);
        Technology::create(['name' => 'Javascript', 'slug' => 'javascript']);
        Technology::create(['name' => 'React', 'slug' => 'react']);
        Technology::create(['name' => 'MySQL', 'slug' => 'mysql']);
        Technology::create(['name' => 'Express', 'slug' => 'express']);
        Technology::create(['name' => 'Node', 'slug' => 'node']);
        Technology::create(['name' => 'PHP', 'slug' => 'php']);
        Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);
        */
    }
}
