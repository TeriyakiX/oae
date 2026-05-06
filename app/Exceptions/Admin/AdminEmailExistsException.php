<?php

declare(strict_types=1);

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Http\Response;

final class AdminEmailExistsException extends Exception
{
    protected $message = 'responses.admin.email_exists';
    protected $code = Response::HTTP_CONFLICT;
}
