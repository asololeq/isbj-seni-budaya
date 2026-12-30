<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Seni Rupa Murni',
            'Kriya Seni',
            'Desain Komunikasi Visual',
            'Desain Interior',
            'Seni Tari',
            'Seni Musik',
            'Penciptaan Teater',
            'Film dan Televisi',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(10),
            'content' => fake()->paragraphs(4, true),
            'image' => 'https://picsum.photos/seed/' . Str::slug($name) . '/800/600',
            'status' => 'published',
        ];
    }
}
