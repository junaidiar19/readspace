<?php

use App\Enums\ContentStatus;
use App\Enums\CoursePricing;
use App\Enums\CourseVisibility;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Folder;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('courses page is available for verified users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertSuccessful()
        ->assertSee('Courses');
});

test('user can create folder course chapter and lesson', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::courses')
        ->set('folderTitle', 'Technology')
        ->call('saveFolder')
        ->set('courseTitle', 'Laravel Basics')
        ->set('courseSlug', 'laravel-basics')
        ->set('courseDescription', 'A calm Laravel course.')
        ->set('courseFolderId', Folder::query()->where('user_id', $user->id)->first()->id)
        ->set('courseVisibility', CourseVisibility::PublicAccess)
        ->set('coursePricing', CoursePricing::Free)
        ->call('saveCourse')
        ->set('chapterTitle', 'Getting Started')
        ->call('saveChapter')
        ->set('lessonChapterId', Chapter::query()->first()->id)
        ->set('lessonTitle', 'Install Laravel')
        ->set('lessonSlug', 'install-laravel')
        ->set('lessonContent', '# Install Laravel')
        ->call('saveLesson');

    expect(Folder::query()->whereBelongsTo($user)->where('title', 'Technology')->exists())->toBeTrue();
    expect(Course::query()->whereBelongsTo($user)->where('slug', 'laravel-basics')->exists())->toBeTrue();
    expect(Chapter::query()->where('title', 'Getting Started')->exists())->toBeTrue();
    expect(Lesson::query()->where('slug', 'install-laravel')->exists())->toBeTrue();
});

test('course and lesson publishing uses enum values', function () {
    $user = User::factory()->create();
    $course = Course::factory()->for($user)->create();
    $chapter = Chapter::factory()->for($course)->create();
    $lesson = Lesson::factory()->for($chapter)->create();

    Livewire::actingAs($user)
        ->test('pages::courses')
        ->call('toggleCoursePublish', $course->id)
        ->call('toggleLessonPublish', $lesson->id);

    expect($course->fresh()->status->value)->toBe(ContentStatus::Published);
    expect($course->fresh()->published_at)->not->toBeNull();
    expect($lesson->fresh()->status->value)->toBe(ContentStatus::Published);
    expect($lesson->fresh()->published_at)->not->toBeNull();
});

test('users cannot mutate another users content', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = Course::factory()->for($owner)->create();

    expect(fn () => Livewire::actingAs($other)
        ->test('pages::courses')
        ->call('toggleCoursePublish', $course->id))
        ->toThrow(ModelNotFoundException::class);

    expect($course->fresh()->status->value)->toBe(ContentStatus::Draft);
});
