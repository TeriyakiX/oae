<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Response;

final class AuthUnauthorizedException extends Exception
{
    protected $message = 'responses.auth.unauthorized';
    protected $code = Response::HTTP_UNAUTHORIZED;
}
