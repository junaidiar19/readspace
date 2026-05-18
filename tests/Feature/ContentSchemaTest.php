<?php

use Illuminate\Support\Facades\Schema;

test('content migrations use string backed status fields instead of database enums', function () {
    $migrationFiles = [
        database_path('migrations/2026_05_18_090646_create_folders_table.php'),
        database_path('migrations/2026_05_18_090647_create_courses_table.php'),
        database_path('migrations/2026_05_18_090648_create_chapters_table.php'),
        database_path('migrations/2026_05_18_090649_create_lessons_table.php'),
    ];

    foreach ($migrationFiles as $migrationFile) {
        expect(file_get_contents($migrationFile))->not->toContain('->enum(');
    }
});

test('content schema matches the documentation style course structure', function () {
    expect(Schema::hasColumns('folders', [
        'user_id',
        'title',
        'sort_order',
    ]))->toBeTrue();

    expect(Schema::hasColumns('courses', [
        'user_id',
        'folder_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'visibility',
        'pricing',
        'status',
        'price_amount',
        'price_currency',
        'published_at',
    ]))->toBeTrue();

    expect(Schema::hasColumns('chapters', [
        'course_id',
        'title',
        'sort_order',
    ]))->toBeTrue();

    expect(Schema::hasColumns('lessons', [
        'chapter_id',
        'title',
        'slug',
        'content_markdown',
        'sort_order',
        'estimated_reading_time',
        'status',
        'published_at',
    ]))->toBeTrue();
});
