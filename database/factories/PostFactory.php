<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => fake()->unique()->sentence(6, true),
            'description' => fake()->paragraph(3, true),
            'image'       => null,
        ];
    }
}
