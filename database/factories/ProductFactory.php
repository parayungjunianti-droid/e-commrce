<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->numberBetween(45, 240) * 1000;

        return [
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'sku' => 'SUL-'.Str::upper(Str::random(6)),
            'description' => fake()->paragraph(3),
            'origin' => fake()->randomElement(['Toraja Utara', 'Toraja Barat', 'Sesean', 'Bittuang']),
            'roast' => fake()->randomElement(['Light', 'Medium', 'Medium-dark']),
            'notes' => fake()->randomElement(['Cokelat hitam, jeruk manis', 'Gula aren, rempah', 'Karamel, kacang']),
            'price' => $price,
            'weight_grams' => fake()->randomElement([200, 250, 500, 1000]),
            'stock' => fake()->numberBetween(4, 60),
            'tone' => fake()->randomElement(['clay', 'moss', 'sand', 'ember', 'ink']),
            'is_featured' => fake()->boolean(30),
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn (): array => ['stock' => 0]);
    }
}
