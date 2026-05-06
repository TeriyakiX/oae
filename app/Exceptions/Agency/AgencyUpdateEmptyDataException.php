<?php

declare(strict_types=1);

namespace App\Exceptions\Agency;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class AgencyUpdateEmptyDataException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.agency.update_empty_data'),
            code: Response::HTTP_BAD_REQUEST
        );
    }
}
