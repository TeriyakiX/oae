<?php

declare(strict_types=1);

namespace App\Exceptions\Lead;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class LeadNotFoundException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.lead.not_found'),
            code: Response::HTTP_NOT_FOUND
        );
    }
}
