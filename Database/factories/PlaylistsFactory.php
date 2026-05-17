<?php

namespace Modules\Sounds\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Sounds\Models\Playlists;
use Modules\Sounds\Models\Sounds;
use Illuminate\Support\Str;


class PlaylistsFactory extends Factory
{

    protected $model = Playlists::class;


    public function definition(): array
    {

        $name = $this->faker->words(2, true);

        return [
            'name' => ['en' => $name],  // Hvis du bruger translatable felter
            'slug' => Str::slug($name),
            'type' => 'playlist',
            'active' => true,
            'sorting' => $this->faker->numberBetween(1, 100),
        ];

    }


    public function configure()
    {

        return $this->afterCreating(function (Playlists $playlist) {
            // Opret 3 sounds til playlisten
            $sounds = Sounds::factory()->count(3)->create();

            // Brug setCategories på hver sound for at tilføje playlisten som kategori
            foreach ($sounds as $sound) {
                $sound->setCategories([$playlist->id]);
            }
        });

    }
    
}
