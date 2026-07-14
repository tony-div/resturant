<?php

namespace Database\Factories;

use App\Models\Dish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dish>
 */
class DishFactory extends Factory
{
    protected $model = Dish::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Margherita Pizza',
                'Pepperoni Pizza',
                'Caesar Salad',
                'Grilled Salmon',
                'Beef Burger',
                'Chicken Tikka Masala',
                'Pad Thai',
                'Mushroom Risotto',
                'Fish and Chips',
                'Steak Frites',
                'Spaghetti Carbonara',
                'Greek Salad',
                'Tacos al Pastor',
                'Sushi Platter',
                'Lamb Chops',
            ]),
            'desc' => fake()->paragraph(),
            'photoPath' => 'dishes/sample-'.fake()->numberBetween(1, 5).'.jpg',
            'price' => fake()->randomFloat(2, 5, 50),
            'isAvailable' => fake()->boolean(80),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'isAvailable' => true,
        ]);
    }

    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'isAvailable' => false,
        ]);
    }
}
