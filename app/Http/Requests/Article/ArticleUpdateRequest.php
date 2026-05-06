<?php

declare(strict_types=1);

namespace App\Http\Requests\Article;

use App\DTOs\Article\ArticleUpdateDto;
use App\Enums\Article\ArticleCategoryEnum;
use App\Enums\Article\ArticleTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

final class ArticleUpdateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return Auth::check();
    }

    public final function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'author' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::in(ArticleCategoryEnum::getValues())],
            'type' => ['nullable', 'string', Rule::in(ArticleTypeEnum::getValues())],
            'image' => ['nullable', 'image', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public final function toDto(): ArticleUpdateDto
    {
        return new ArticleUpdateDto(
            title: $this->input('title'),
            slug: $this->input('slug'),
            content: $this->input('content'),
            excerpt: $this->input('excerpt'),
            author: $this->input('author'),
            category: $this->input('category'),
            type: $this->input('type'),
            image: $this->file('image'),
            remove_image: $this->input('remove_image'),
            is_published: $this->input('is_published'),
            published_at: $this->input('published_at'),
            sort_order: $this->input('sort_order'),
        );
    }
}
