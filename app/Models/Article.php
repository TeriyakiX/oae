<?php

declare(strict_types=1);

namespace App\Models;

use App\QueryBuilders\Article\ArticleQueryBuilder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

final class Article extends Model implements HasMedia
{
    use HasUuids, SoftDeletes, InteractsWithMedia;

    public const DATABASE_TABLE = 'articles';

    public const ID = 'id';
    public const TITLE = 'title';
    public const SLUG = 'slug';
    public const CONTENT = 'content';
    public const EXCERPT = 'excerpt';
    public const AUTHOR = 'author';
    public const CATEGORY = 'category';
    public const TYPE = 'type';
    public const IMAGE = 'image';
    public const IS_PUBLISHED = 'is_published';
    public const PUBLISHED_AT = 'published_at';
    public const VIEWS = 'views';
    public const SORT_ORDER = 'sort_order';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';
    public const DELETED_AT = 'deleted_at';

    protected $table = self::DATABASE_TABLE;

    protected $fillable = [
        self::TITLE,
        self::SLUG,
        self::CONTENT,
        self::EXCERPT,
        self::AUTHOR,
        self::CATEGORY,
        self::TYPE,
        self::IMAGE,
        self::IS_PUBLISHED,
        self::PUBLISHED_AT,
        self::VIEWS,
        self::SORT_ORDER,
    ];

    protected $casts = [
        self::IS_PUBLISHED => 'boolean',
        self::PUBLISHED_AT => 'datetime',
        self::VIEWS => 'integer',
        self::SORT_ORDER => 'integer',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime',
        self::DELETED_AT => 'datetime',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')
                    ->width(150)
                    ->height(150)
                    ->sharpen(10);

                $this->addMediaConversion('medium')
                    ->width(600)
                    ->height(400)
                    ->sharpen(10);
            });
    }

    public function newEloquentBuilder($query): ArticleQueryBuilder
    {
        return new ArticleQueryBuilder($query);
    }
}
