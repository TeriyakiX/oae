<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Response;

final class AuthLoginFailedException extends Exception
{
    protected $message = 'responses.auth.login_failed';
    protected $code = Response::HTTP_UNAUTHORIZED;
}
