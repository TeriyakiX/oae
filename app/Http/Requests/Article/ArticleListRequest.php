<?php

declare(strict_types=1);

namespace App\Http\Requests\Article;

use App\DTOs\Article\ArticleListDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class ArticleListRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'category' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'order_by' => ['nullable', 'string', 'in:title,sort_order,published_at,created_at,views'],
            'order_direction' => ['nullable', 'string', 'in:asc,desc'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public final function toDto(): ArticleListDto
    {
        return new ArticleListDto(
            search: $this->input('search'),
            is_published: $this->has('is_published') ? $this->boolean('is_published') : null,
            category: $this->input('category'),
            type: $this->input('type'),
            order_by: $this->input('order_by', 'published_at'),
            order_direction: $this->input('order_direction', 'desc'),
            limit: $this->input('limit') ? (int) $this->input('limit') : null,
            offset: $this->input('offset') ? (int) $this->input('offset') : null,
        );
    }
}
