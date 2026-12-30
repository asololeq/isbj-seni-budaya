<?php

namespace Database\Factories;

use App\Models\Artwork;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Artwork>
 */
class ArtworkFactory extends Factory
{
    protected $model = Artwork::class;

    public function definition(): array
    {
        $title = fake()->sentence(3);
        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'artist_name' => fake()->name(),
            'category' => fake()->randomElement(['Seni Rupa', 'Desain', 'Kriya', 'Musik', 'Tari', 'Teater', 'Film']),
            'medium' => fake()->randomElement(['Cat Minyak di Kanvas', 'Kayu Jati', 'Digital Illustration', 'Instalasi Logam', 'Mixed Media']),
            'year' => fake()->numberBetween(2023, 2026),
            'description' => fake()->paragraph(),
            'image' => 'https://picsum.photos/seed/' . Str::slug($title) . '/800/600',
            'is_featured' => fake()->boolean(20), // 20% chance featured
            'status' => 'published',
        ];
    }
}
