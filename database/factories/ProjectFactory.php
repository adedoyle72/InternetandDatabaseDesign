<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition()
    {
        // Generate valid date range
        $start = $this->faker->dateTimeBetween('-1 year', 'now');
        $end = $this->faker->dateTimeBetween($start, '+6 months');

        return [
            'uid' => User::factory(), // ensures valid foreign key

            'title' => $this->faker->sentence(4),
            'short_description' => $this->faker->paragraph(2),

            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),

            'phase' => $this->faker->randomElement([
                'design',
                'development',
                'testing',
                'deployment',
                'complete',
            ]),
        ];
    }
}
