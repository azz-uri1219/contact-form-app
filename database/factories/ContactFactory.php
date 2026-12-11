<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'first_name' => fake()->firstname(),
            'last_name' => fake()->lastname(),
            'gender' => fake()->numberBetween(1, 3),
            'email' => fake()->safeEmail(),
            'tel' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'building' => fake()->buildingNumber(),
            'detail' => fake()->text(120),
        ];
    }
}
