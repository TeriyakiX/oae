<?php

declare(strict_types=1);

namespace App\Exceptions\Article;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ArticleUpdateEmptyDataException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: __('exceptions.article.update_empty_data'),
            code: Response::HTTP_BAD_REQUEST
        );
    }
}
