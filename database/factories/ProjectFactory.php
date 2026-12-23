<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return ['slug' => fake()->unique()->slug(), 'title' => ['en' => 'Example', 'pt' => 'Exemplo'], 'body' => ['en' => 'Test body', 'pt' => 'Corpo de teste'], 'status' => 'draft', 'published_at' => now(), 'technologies' => ['PHP'], 'summary' => ['en' => 'Test', 'pt' => 'Teste']];
    }
}
