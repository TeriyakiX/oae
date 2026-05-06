<?php

declare(strict_types=1);

namespace App\Exceptions\Agency;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class AgencySlugExistsException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.agency.slug_exists'),
            code: Response::HTTP_CONFLICT
        );
    }
}
