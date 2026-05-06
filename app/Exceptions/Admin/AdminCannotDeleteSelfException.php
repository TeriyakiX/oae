<?php

declare(strict_types=1);

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Http\Response;

final class AdminCannotDeleteSelfException extends Exception
{
    protected $message = 'responses.admin.cannot_delete_self';
    protected $code = Response::HTTP_FORBIDDEN;
}
