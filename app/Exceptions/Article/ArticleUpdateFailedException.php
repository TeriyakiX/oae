<?php

declare(strict_types=1);

namespace App\Exceptions\Article;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ArticleUpdateFailedException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.article.update_failed'),
            code: Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
