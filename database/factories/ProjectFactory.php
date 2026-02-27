<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $name = $this->faker->company() . " Action";

        return [
            'name'         => $name,
            'slug'         => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 999),
            'project_code' => 'PRJ-' . strtoupper($this->faker->bothify('??-####')),
            'description'  => $this->faker->paragraph(),
            'status'       => $this->faker->randomElement(['active', 'termine', 'planifie']),
            'budget'       => $this->faker->numberBetween(5000, 100000),
            'start_date'   => $this->faker->dateTimeBetween('-1 year', 'now'),
            'end_date'     => $this->faker->dateTimeBetween('now', '+1 year'),
        ];
    }
}
