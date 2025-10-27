<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'year' => $this->faker->numberBetween(1990, 2025),
            'cover' => $this->faker->image('public/assets/covers', 400, 600, null, false),
            'price' => $this->faker->randomFloat(2, 50000, 200000), 
            'stock' => $this->faker->numberBetween(1, 100),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'publisher_id' => Publisher::inRandomOrder()->first()?->id ?? Publisher::factory(),
        ];
    }
}

