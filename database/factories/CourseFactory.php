<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Enums\CoursePricing;
use App\Enums\CourseVisibility;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'user_id' => User::factory(),
            'folder_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraph(),
            'thumbnail' => null,
            'visibility' => CourseVisibility::PrivateAccess,
            'pricing' => CoursePricing::Free,
            'status' => ContentStatus::Draft,
            'price_amount' => null,
            'price_currency' => null,
            'published_at' => null,
        ];
    }
}
