<?php

declare(strict_types=1);

namespace App\Http\Requests\Article;

use App\DTOs\Article\ArticleCreateDto;
use App\Enums\Article\ArticleCategoryEnum;
use App\Enums\Article\ArticleTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

final class ArticleCreateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return Auth::check();
    }

    public final function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'excerpt' => ['nullable', 'string'],
            'author' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::in(ArticleCategoryEnum::getValues())],
            'type' => ['nullable', 'string', Rule::in(ArticleTypeEnum::getValues())],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public final function toDto(): ArticleCreateDto
    {
        return new ArticleCreateDto(
            title: $this->validated('title'),
            slug: '',
            content: $this->validated('content'),
            excerpt: $this->validated('excerpt'),
            author: $this->validated('author'),
            category: $this->validated('category'),
            type: $this->validated('type'),
            image: $this->file('image'),
            is_published: $this->validated('is_published') ?? false,
            published_at: $this->validated('published_at'),
            sort_order: (int) ($this->validated('sort_order') ?? 0),
        );
    }
}
