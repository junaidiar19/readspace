<?php

declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

final class CourseVisibility extends Enum
{
    public const PrivateAccess = 'private';

    public const PublicAccess = 'public';
}
