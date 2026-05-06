<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Response;

final class AuthUserNotFoundException extends Exception
{
    protected $message = 'responses.auth.user_not_found';
    protected $code = Response::HTTP_UNAUTHORIZED;
}
