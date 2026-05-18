<?php

declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

final class CoursePricing extends Enum
{
    public const Free = 'free';

    public const Paid = 'paid';
}
