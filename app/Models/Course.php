<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\CoursePricing;
use App\Enums\CourseVisibility;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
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
])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    protected $attributes = [
        'visibility' => CourseVisibility::PrivateAccess,
        'pricing' => CoursePricing::Free,
        'status' => ContentStatus::Draft,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visibility' => CourseVisibility::class,
            'pricing' => CoursePricing::class,
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('sort_order');
    }
}
