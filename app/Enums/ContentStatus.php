<?php

declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

final class ContentStatus extends Enum
{
    public const Draft = 'draft';

    public const Published = 'published';
}
