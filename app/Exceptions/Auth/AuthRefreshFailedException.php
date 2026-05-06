<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Response;

final class AuthRefreshFailedException extends Exception
{
    protected $message = 'responses.auth.refresh_failed';
    protected $code = Response::HTTP_UNAUTHORIZED;
}
