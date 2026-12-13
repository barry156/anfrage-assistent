<?php

namespace Database\Factories;

use App\Models\Anfrage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Anfrage>
 */
class AnfrageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'customer_name' => fake()->company(),
            'customer_email' => fake()->safeEmail(),
            'message' => 'Wir möchten unsere Terminvergabe digitalisieren. Kunden sollen online einen Termin buchen können.',
        ];
    }
}
