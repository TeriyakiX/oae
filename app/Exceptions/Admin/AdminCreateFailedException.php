<?php

declare(strict_types=1);

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Http\Response;

final class AdminCreateFailedException extends Exception
{
    protected $message = 'responses.admin.create_failed';
    protected $code = Response::HTTP_INTERNAL_SERVER_ERROR;
}
