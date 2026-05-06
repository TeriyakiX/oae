<?php

declare(strict_types=1);

namespace App\Exceptions\Article;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ArticleNotFoundException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.article.not_found'),
            code: Response::HTTP_NOT_FOUND
        );
    }
}
