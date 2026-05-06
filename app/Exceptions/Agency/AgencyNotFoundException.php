<?php

declare(strict_types=1);

namespace App\Exceptions\Agency;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class AgencyNotFoundException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.agency.not_found'),
            code: Response::HTTP_NOT_FOUND
        );
    }
}
