<?php

namespace Modules\Sounds\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Sounds\Models\MediaSeen;

class MediaSeenFactory extends Factory
{
    protected $model = MediaSeen::class;

    public function definition()
    {
        return [
            'media_id' => $this->faker->numberBetween(1, 100), // Adjust range as needed
            'user_id' => $this->faker->numberBetween(1, 50), // Adjust range as needed
            'seen' => $this->faker->boolean,
            'seen_amount' => $this->faker->numberBetween(1, 100),
            'seen_prc' => $this->faker->numberBetween(0, 100),
        ];
    }
}
