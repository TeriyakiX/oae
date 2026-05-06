<?php

declare(strict_types=1);

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Http\Response;

final class AdminDeleteFailedException extends Exception
{
    protected $message = 'responses.admin.delete_failed';
    protected $code = Response::HTTP_INTERNAL_SERVER_ERROR;
}
