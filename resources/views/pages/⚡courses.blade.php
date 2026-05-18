<?php

use App\Enums\ContentStatus;
use App\Enums\CoursePricing;
use App\Enums\CourseVisibility;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Folder;
use App\Models\Lesson;
use BenSampo\Enum\Rules\EnumValue;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Courses')] class extends Component
{
    public ?int $selectedCourseId = null;

    public ?int $editingCourseId = null;

    public string $folderTitle = '';

    public string $courseTitle = '';

    public string $courseSlug = '';

    public string $courseDescription = '';

    public ?int $courseFolderId = null;

    public string $courseVisibility = CourseVisibility::PrivateAccess;

    public string $coursePricing = CoursePricing::Free;

    public ?int $priceAmount = null;

    public string $priceCurrency = 'IDR';

    public string $chapterTitle = '';

    public ?int $lessonChapterId = null;

    public string $lessonTitle = '';

    public string $lessonSlug = '';

    public string $lessonContent = '';

    public int $estimatedReadingTime = 5;

    public function saveFolder(): void
    {
        $validated = $this->validate([
            'folderTitle' => ['required', 'string', 'max:120'],
        ]);

        Folder::query()->create([
            'user_id' => Auth::id(),
            'title' => $validated['folderTitle'],
            'sort_order' => Folder::query()->where('user_id', Auth::id())->count(),
        ]);

        $this->reset('folderTitle');

        Flux::toast(variant: 'success', text: __('Folder created.'));
    }

    public function deleteFolder(int $folderId): void
    {
        Folder::query()
            ->where('user_id', Auth::id())
            ->findOrFail($folderId)
            ->delete();

        Flux::toast(variant: 'success', text: __('Folder deleted.'));
    }

    public function editCourse(int $courseId): void
    {
        $course = $this->userCourse($courseId);

        $this->editingCourseId = $course->id;
        $this->selectedCourseId = $course->id;
        $this->courseTitle = $course->title;
        $this->courseSlug = $course->slug;
        $this->courseDescription = $course->description ?? '';
        $this->courseFolderId = $course->folder_id;
        $this->courseVisibility = $course->visibility->value;
        $this->coursePricing = $course->pricing->value;
        $this->priceAmount = $course->price_amount;
        $this->priceCurrency = $course->price_currency ?? 'IDR';
    }

    public function saveCourse(): void
    {
        $validated = $this->validate([
            'courseTitle' => ['required', 'string', 'max:160'],
            'courseSlug' => [
                'required',
                'string',
                'max:180',
                Rule::unique('courses', 'slug')->ignore($this->editingCourseId),
            ],
            'courseDescription' => ['nullable', 'string', 'max:2000'],
            'courseFolderId' => [
                'nullable',
                Rule::exists('folders', 'id')->where('user_id', Auth::id()),
            ],
            'courseVisibility' => ['required', new EnumValue(CourseVisibility::class)],
            'coursePricing' => ['required', new EnumValue(CoursePricing::class)],
            'priceAmount' => ['nullable', 'integer', 'min:1000'],
            'priceCurrency' => ['nullable', 'string', 'size:3'],
        ]);

        $pricing = $validated['coursePricing'];

        $course = Course::query()->updateOrCreate(
            ['id' => $this->editingCourseId, 'user_id' => Auth::id()],
            [
                'user_id' => Auth::id(),
                'folder_id' => $validated['courseFolderId'],
                'title' => $validated['courseTitle'],
                'slug' => Str::slug($validated['courseSlug']),
                'description' => $validated['courseDescription'] ?: null,
                'visibility' => $validated['courseVisibility'],
                'pricing' => $pricing,
                'price_amount' => $pricing === CoursePricing::Paid ? $validated['priceAmount'] : null,
                'price_currency' => $pricing === CoursePricing::Paid ? Str::upper($validated['priceCurrency'] ?? 'IDR') : null,
            ],
        );

        $this->selectedCourseId = $course->id;
        $this->resetCourseForm();

        Flux::toast(variant: 'success', text: __('Course saved.'));
    }

    public function deleteCourse(int $courseId): void
    {
        $this->userCourse($courseId)->delete();

        if ($this->selectedCourseId === $courseId) {
            $this->selectedCourseId = null;
        }

        Flux::toast(variant: 'success', text: __('Course deleted.'));
    }

    public function toggleCoursePublish(int $courseId): void
    {
        $course = $this->userCourse($courseId);
        $isPublished = $course->status->value === ContentStatus::Published;

        $course->update([
            'status' => $isPublished ? ContentStatus::Draft : ContentStatus::Published,
            'published_at' => $isPublished ? null : now(),
        ]);

        Flux::toast(variant: 'success', text: $isPublished ? __('Course unpublished.') : __('Course published.'));
    }

    public function saveChapter(): void
    {
        $validated = $this->validate([
            'selectedCourseId' => ['required', 'integer'],
            'chapterTitle' => ['required', 'string', 'max:160'],
        ]);

        $course = $this->userCourse((int) $validated['selectedCourseId']);

        Chapter::query()->create([
            'course_id' => $course->id,
            'title' => $validated['chapterTitle'],
            'sort_order' => $course->chapters()->count(),
        ]);

        $this->reset('chapterTitle');

        Flux::toast(variant: 'success', text: __('Chapter created.'));
    }

    public function deleteChapter(int $chapterId): void
    {
        $this->userChapter($chapterId)->delete();

        Flux::toast(variant: 'success', text: __('Chapter deleted.'));
    }

    public function saveLesson(): void
    {
        $validated = $this->validate([
            'lessonChapterId' => ['required', 'integer'],
            'lessonTitle' => ['required', 'string', 'max:180'],
            'lessonSlug' => [
                'required',
                'string',
                'max:180',
                Rule::unique('lessons', 'slug')->where('chapter_id', $this->lessonChapterId),
            ],
            'lessonContent' => ['nullable', 'string'],
            'estimatedReadingTime' => ['required', 'integer', 'min:1', 'max:240'],
        ]);

        $chapter = $this->userChapter((int) $validated['lessonChapterId']);

        Lesson::query()->create([
            'chapter_id' => $chapter->id,
            'title' => $validated['lessonTitle'],
            'slug' => Str::slug($validated['lessonSlug']),
            'content_markdown' => $validated['lessonContent'] ?: null,
            'sort_order' => $chapter->lessons()->count(),
            'estimated_reading_time' => $validated['estimatedReadingTime'],
            'status' => ContentStatus::Draft,
        ]);

        $this->resetLessonForm();

        Flux::toast(variant: 'success', text: __('Lesson created.'));
    }

    public function toggleLessonPublish(int $lessonId): void
    {
        $lesson = $this->userLesson($lessonId);
        $isPublished = $lesson->status->value === ContentStatus::Published;

        $lesson->update([
            'status' => $isPublished ? ContentStatus::Draft : ContentStatus::Published,
            'published_at' => $isPublished ? null : now(),
        ]);

        Flux::toast(variant: 'success', text: $isPublished ? __('Lesson unpublished.') : __('Lesson published.'));
    }

    public function deleteLesson(int $lessonId): void
    {
        $this->userLesson($lessonId)->delete();

        Flux::toast(variant: 'success', text: __('Lesson deleted.'));
    }

    public function updatedCourseTitle(string $value): void
    {
        if ($this->editingCourseId === null) {
            $this->courseSlug = Str::slug($value);
        }
    }

    public function updatedLessonTitle(string $value): void
    {
        $this->lessonSlug = Str::slug($value);
    }

    #[Computed]
    public function folders(): Collection
    {
        return Folder::query()
            ->where('user_id', Auth::id())
            ->withCount('courses')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();
    }

    #[Computed]
    public function courses(): Collection
    {
        return Course::query()
            ->where('user_id', Auth::id())
            ->with(['folder'])
            ->withCount(['chapters'])
            ->latest()
            ->get();
    }

    #[Computed]
    public function selectedCourse(): ?Course
    {
        if ($this->selectedCourseId === null) {
            return null;
        }

        return Course::query()
            ->where('user_id', Auth::id())
            ->with(['chapters.lessons'])
            ->find($this->selectedCourseId);
    }

    private function resetCourseForm(): void
    {
        $this->reset(
            'editingCourseId',
            'courseTitle',
            'courseSlug',
            'courseDescription',
            'courseFolderId',
            'priceAmount',
        );

        $this->courseVisibility = CourseVisibility::PrivateAccess;
        $this->coursePricing = CoursePricing::Free;
        $this->priceCurrency = 'IDR';
    }

    private function resetLessonForm(): void
    {
        $this->reset('lessonChapterId', 'lessonTitle', 'lessonSlug', 'lessonContent');

        $this->estimatedReadingTime = 5;
    }

    private function userCourse(int $courseId): Course
    {
        return Course::query()
            ->where('user_id', Auth::id())
            ->findOrFail($courseId);
    }

    private function userChapter(int $chapterId): Chapter
    {
        return Chapter::query()
            ->whereHas('course', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($chapterId);
    }

    private function userLesson(int $lessonId): Lesson
    {
        return Lesson::query()
            ->whereHas('chapter.course', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($lessonId);
    }
};
?>

<section class="w-full space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <flux:heading size="xl">{{ __('Courses') }}</flux:heading>
            <flux:subheading>{{ __('Build documentation-style learning paths.') }}</flux:subheading>
        </div>

        <flux:button variant="filled" icon="plus" wire:click="resetCourseForm">
            {{ __('New course') }}
        </flux:button>
    </div>

    <div class="grid gap-6 xl:grid-cols-[300px_minmax(0,1fr)]">
        <aside class="space-y-4">
            <form wire:submit="saveFolder" class="space-y-3 rounded-lg border border-zinc-200 p-4 dark:border-white/10">
                <flux:heading size="lg">{{ __('Folders') }}</flux:heading>
                <flux:input wire:model="folderTitle" :label="__('Folder name')" placeholder="Technology" />
                <flux:button type="submit" variant="primary" icon="folder-plus" class="w-full">
                    {{ __('Create folder') }}
                </flux:button>
            </form>

            <div class="space-y-2">
                @forelse ($this->folders as $folder)
                    <div wire:key="folder-{{ $folder->id }}" class="flex items-center justify-between rounded-lg border border-zinc-200 px-3 py-2 dark:border-white/10">
                        <div class="min-w-0">
                            <div class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $folder->title }}</div>
                            <div class="text-xs text-zinc-500">{{ trans_choice(':count course|:count courses', $folder->courses_count) }}</div>
                        </div>
                        <flux:button size="sm" variant="ghost" icon="trash" wire:click="deleteFolder({{ $folder->id }})" wire:confirm="{{ __('Delete this folder?') }}" />
                    </div>
                @empty
                    <flux:text>{{ __('No folders yet.') }}</flux:text>
                @endforelse
            </div>
        </aside>

        <div class="space-y-6">
            <form wire:submit="saveCourse" class="space-y-5 rounded-lg border border-zinc-200 p-5 dark:border-white/10">
                <div class="flex items-center justify-between gap-3">
                    <flux:heading size="lg">{{ $editingCourseId ? __('Edit course') : __('Create course') }}</flux:heading>
                    @if ($editingCourseId)
                        <flux:badge>{{ __('Editing') }}</flux:badge>
                    @endif
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model.live="courseTitle" :label="__('Title')" placeholder="Laravel from zero" />
                    <flux:input wire:model="courseSlug" :label="__('Slug')" placeholder="laravel-from-zero" />
                </div>

                <flux:textarea wire:model="courseDescription" :label="__('Description')" rows="3" />

                <div class="grid gap-4 md:grid-cols-3">
                    <flux:select wire:model="courseFolderId" :label="__('Folder')">
                        <flux:select.option value="">{{ __('No folder') }}</flux:select.option>
                        @foreach ($this->folders as $folder)
                            <flux:select.option :value="$folder->id">{{ $folder->title }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model="courseVisibility" :label="__('Visibility')">
                        <flux:select.option value="{{ CourseVisibility::PrivateAccess }}">{{ __('Private') }}</flux:select.option>
                        <flux:select.option value="{{ CourseVisibility::PublicAccess }}">{{ __('Public') }}</flux:select.option>
                    </flux:select>

                    <flux:select wire:model.live="coursePricing" :label="__('Pricing')">
                        <flux:select.option value="{{ CoursePricing::Free }}">{{ __('Free') }}</flux:select.option>
                        <flux:select.option value="{{ CoursePricing::Paid }}">{{ __('Paid') }}</flux:select.option>
                    </flux:select>
                </div>

                @if ($coursePricing === CoursePricing::Paid)
                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input wire:model="priceAmount" :label="__('Price amount')" type="number" min="1000" />
                        <flux:input wire:model="priceCurrency" :label="__('Currency')" maxlength="3" />
                    </div>
                @endif

                <div class="flex justify-end">
                    <flux:button type="submit" variant="primary" icon="check">
                        {{ __('Save course') }}
                    </flux:button>
                </div>
            </form>

            <div class="grid gap-4 lg:grid-cols-2">
                @forelse ($this->courses as $course)
                    <article wire:key="course-{{ $course->id }}" class="space-y-4 rounded-lg border border-zinc-200 p-4 dark:border-white/10">
                        <div class="flex items-start justify-between gap-3">
                            <button type="button" wire:click="$set('selectedCourseId', {{ $course->id }})" class="min-w-0 text-left">
                                <div class="truncate font-medium text-zinc-900 dark:text-white">{{ $course->title }}</div>
                                <div class="mt-1 flex flex-wrap gap-2">
                                    <flux:badge size="sm">{{ $course->status->description }}</flux:badge>
                                    <flux:badge size="sm">{{ $course->visibility->description }}</flux:badge>
                                    <flux:badge size="sm">{{ $course->pricing->description }}</flux:badge>
                                </div>
                            </button>

                            <flux:dropdown>
                                <flux:button size="sm" variant="ghost" icon="ellipsis-horizontal" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil-square" wire:click="editCourse({{ $course->id }})">{{ __('Edit') }}</flux:menu.item>
                                    <flux:menu.item icon="rocket-launch" wire:click="toggleCoursePublish({{ $course->id }})">
                                        {{ $course->status->value === ContentStatus::Published ? __('Unpublish') : __('Publish') }}
                                    </flux:menu.item>
                                    <flux:menu.item icon="trash" variant="danger" wire:click="deleteCourse({{ $course->id }})" wire:confirm="{{ __('Delete this course?') }}">{{ __('Delete') }}</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </div>

                        <div class="text-sm text-zinc-500">
                            {{ $course->folder?->title ?? __('No folder') }} · {{ trans_choice(':count chapter|:count chapters', $course->chapters_count) }}
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-zinc-300 p-8 text-center dark:border-white/15">
                        <flux:heading size="lg">{{ __('No courses yet') }}</flux:heading>
                        <flux:text>{{ __('Create your first reading-first course.') }}</flux:text>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @if ($this->selectedCourse)
        <div class="space-y-5 rounded-lg border border-zinc-200 p-5 dark:border-white/10">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <flux:heading size="lg">{{ $this->selectedCourse->title }}</flux:heading>
                    <flux:subheading>{{ __('Chapters and lessons') }}</flux:subheading>
                </div>
            </div>

            <form wire:submit="saveChapter" class="grid gap-3 md:grid-cols-[minmax(0,1fr)_auto]">
                <flux:input wire:model="chapterTitle" :label="__('Chapter title')" placeholder="Getting started" />
                <div class="flex items-end">
                    <flux:button type="submit" variant="primary" icon="plus">{{ __('Add chapter') }}</flux:button>
                </div>
            </form>

            <div class="space-y-4">
                @forelse ($this->selectedCourse->chapters as $chapter)
                    <div wire:key="chapter-{{ $chapter->id }}" class="rounded-lg border border-zinc-200 p-4 dark:border-white/10">
                        <div class="flex items-center justify-between gap-3">
                            <flux:heading size="base">{{ $chapter->title }}</flux:heading>
                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="deleteChapter({{ $chapter->id }})" wire:confirm="{{ __('Delete this chapter?') }}" />
                        </div>

                        <div class="mt-4 space-y-2">
                            @foreach ($chapter->lessons as $lesson)
                                <div wire:key="lesson-{{ $lesson->id }}" class="flex items-center justify-between gap-3 rounded-md bg-zinc-50 px-3 py-2 dark:bg-white/5">
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $lesson->title }}</div>
                                        <div class="text-xs text-zinc-500">{{ $lesson->status->description }} · {{ $lesson->estimated_reading_time }} min</div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-1">
                                        <flux:button size="sm" variant="ghost" icon="rocket-launch" wire:click="toggleLessonPublish({{ $lesson->id }})" />
                                        <flux:button size="sm" variant="ghost" icon="trash" wire:click="deleteLesson({{ $lesson->id }})" wire:confirm="{{ __('Delete this lesson?') }}" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <flux:text>{{ __('No chapters yet.') }}</flux:text>
                @endforelse
            </div>

            @if ($this->selectedCourse->chapters->isNotEmpty())
                <form wire:submit="saveLesson" class="space-y-4 rounded-lg bg-zinc-50 p-4 dark:bg-white/5">
                    <flux:heading size="base">{{ __('Add lesson') }}</flux:heading>

                    <div class="grid gap-4 md:grid-cols-3">
                        <flux:select wire:model="lessonChapterId" :label="__('Chapter')">
                            <flux:select.option value="">{{ __('Choose chapter') }}</flux:select.option>
                            @foreach ($this->selectedCourse->chapters as $chapter)
                                <flux:select.option :value="$chapter->id">{{ $chapter->title }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:input wire:model.live="lessonTitle" :label="__('Lesson title')" />
                        <flux:input wire:model="lessonSlug" :label="__('Slug')" />
                    </div>

                    <flux:textarea wire:model="lessonContent" :label="__('Markdown content')" rows="6" />

                    <div class="grid gap-4 md:grid-cols-[180px_auto]">
                        <flux:input wire:model="estimatedReadingTime" :label="__('Read time')" type="number" min="1" />
                        <div class="flex items-end justify-end">
                            <flux:button type="submit" variant="primary" icon="plus">{{ __('Add lesson') }}</flux:button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    @endif
</section>
