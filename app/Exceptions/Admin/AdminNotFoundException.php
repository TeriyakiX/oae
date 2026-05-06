<?php

declare(strict_types=1);

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Http\Response;

final class AdminNotFoundException extends Exception
{
    protected $message = 'responses.admin.not_found';
    protected $code = Response::HTTP_NOT_FOUND;
}
