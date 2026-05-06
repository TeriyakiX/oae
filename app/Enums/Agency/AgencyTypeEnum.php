<?php

declare(strict_types=1);

namespace App\Enums\Agency;

enum AgencyTypeEnum: string
{
    case DEVELOPER = 'developer';
    case BROKER = 'broker';
    case BOUTIQUE = 'boutique';
}
