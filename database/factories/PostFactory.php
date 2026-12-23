<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return ['slug' => fake()->unique()->slug(), 'title' => ['en' => 'Example', 'pt' => 'Exemplo'], 'body' => ['en' => 'Test body', 'pt' => 'Corpo de teste'], 'status' => 'draft', 'published_at' => now(), 'author_id' => UserFactory::new(), 'excerpt' => ['en' => 'Test', 'pt' => 'Teste']];
    }
}
