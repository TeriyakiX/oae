<?php

declare(strict_types=1);

namespace App\Exceptions\Lead;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class LeadCreateFailedException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.lead.create_failed'),
            code: Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
