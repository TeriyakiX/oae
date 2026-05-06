<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Agency\AgencyBadgeEnum;
use App\QueryBuilders\Agency\AgencyQueryBuilder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

final class Agency extends Model implements HasMedia
{
    use HasUuids,
        SoftDeletes,
        InteractsWithMedia;

    public final const string DATABASE_TABLE = 'agencies';

    public final const string ID = 'id';
    public final const string NAME = 'name';
    public final const string SLUG = 'slug';
    public final const string DESCRIPTION = 'description';
    public final const string TAGLINE = 'tagline';
    public final const string BADGE_TYPE = 'badge_type';
    public final const string YEAR_FOUNDED = 'year_founded';
    public final const string UNITS_SOLD = 'units_sold';
    public final const string GOOGLE_RATING = 'google_rating';
    public final const string GOOGLE_REVIEWS_COUNT = 'google_reviews_count';
    public final const string SPECS = 'specs';
    public final const string WEBSITE = 'website';
    public final const string EMAIL = 'email';
    public final const string PHONE = 'phone';
    public final const string ADDRESS = 'address';
    public final const string SORT_ORDER = 'sort_order';
    public final const string IS_ACTIVE = 'is_active';
    public final const string CREATED_AT = 'created_at';
    public final const string UPDATED_AT = 'updated_at';
    public final const string DELETED_AT = 'deleted_at';

    protected $table = self::DATABASE_TABLE;

    protected $fillable = [
        self::NAME,
        self::SLUG,
        self::DESCRIPTION,
        self::TAGLINE,
        self::BADGE_TYPE,
        self::YEAR_FOUNDED,
        self::UNITS_SOLD,
        self::GOOGLE_RATING,
        self::GOOGLE_REVIEWS_COUNT,
        self::SPECS,
        self::WEBSITE,
        self::EMAIL,
        self::PHONE,
        self::ADDRESS,
        self::SORT_ORDER,
        self::IS_ACTIVE,
    ];

    protected $attributes = [
        self::SORT_ORDER => 0,
        self::IS_ACTIVE => true,
    ];

    protected function casts(): array
    {
        return [
            self::BADGE_TYPE => AgencyBadgeEnum::class,
            self::SPECS => 'array',
            self::IS_ACTIVE => 'boolean',
            self::SORT_ORDER => 'integer',
            self::YEAR_FOUNDED => 'integer',
            self::GOOGLE_RATING => 'float',
            self::CREATED_AT => 'datetime',
            self::UPDATED_AT => 'datetime',
            self::DELETED_AT => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')
                    ->width(100)
                    ->height(100)
                    ->sharpen(10);

                $this->addMediaConversion('medium')
                    ->width(300)
                    ->height(300)
                    ->sharpen(10);
            });
    }

    public function newEloquentBuilder($query): AgencyQueryBuilder
    {
        return new AgencyQueryBuilder($query);
    }
}
