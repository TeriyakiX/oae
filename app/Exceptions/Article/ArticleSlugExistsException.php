<?php

declare(strict_types=1);

namespace App\Exceptions\Article;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ArticleSlugExistsException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.article.slug_exists'),
            code: Response::HTTP_CONFLICT
        );
    }
}
