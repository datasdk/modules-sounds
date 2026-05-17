<?php

namespace Modules\Sounds\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Sounds\Models\Sounds;

class SoundsFactory extends Factory
{
    protected $model = Sounds::class;

    public function definition()
    {
        return [
            'type' => $this->faker->randomElement(['mp3', 'wav', 'ogg']),
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            // Brug den URL, der er defineret i config filen
            'url' => config('sounds.factory.url'),
            'sorting' => $this->faker->randomNumber(),
            'autostart' => $this->faker->boolean(),
            'access' => $this->faker->randomElement(['public', 'private']),
            'active' => $this->faker->boolean(),
        ];
    }
}
