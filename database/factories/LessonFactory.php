<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'chapter_id' => Chapter::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'content_markdown' => fake()->paragraphs(3, true),
            'sort_order' => fake()->numberBetween(0, 10),
            'estimated_reading_time' => fake()->numberBetween(3, 12),
            'status' => ContentStatus::Draft,
            'published_at' => null,
        ];
    }
}
