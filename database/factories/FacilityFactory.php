<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Gedung Pameran Utama Juwuu',
            'Studio Seni Rupa & Kriya',
            'Teater Arena Terbuka',
            'Laboratorium Multimedia & Film',
            'Perpustakaan Seni dan Budaya',
            'Studio Musik & Rekaman',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(10),
            'content' => fake()->paragraphs(3, true),
            'image' => 'https://picsum.photos/seed/' . Str::slug($name) . '/800/600',
            'status' => 'published',
        ];
    }
}
