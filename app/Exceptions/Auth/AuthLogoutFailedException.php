<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Response;

final class AuthLogoutFailedException extends Exception
{
    protected $message = 'responses.auth.logout_failed';
    protected $code = Response::HTTP_INTERNAL_SERVER_ERROR;
}
