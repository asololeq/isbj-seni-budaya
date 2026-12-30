<?php

namespace Database\Factories;

use App\Models\Exhibition;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Exhibition>
 */
class ExhibitionFactory extends Factory
{
    protected $model = Exhibition::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);
        $startDate = fake()->dateTimeBetween('-1 month', '+2 months');
        $endDate = (clone $startDate)->modify('+2 weeks');

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraphs(2, true),
            'location' => fake()->randomElement(['Galeri Utama ISBJ', 'Gedung Pameran Seni Rupa', 'Auditorium Juwuu', 'Plaza Budaya']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'image' => 'https://picsum.photos/seed/' . Str::slug($title) . '/800/600',
            'status' => 'published',
        ];
    }
}
