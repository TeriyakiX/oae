<?php

declare(strict_types=1);

namespace App\Models;

use App\QueryBuilders\Setting\SettingQueryBuilder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

final class Setting extends Model
{
    use HasUuids;

    public const DATABASE_TABLE = 'settings';

    public const ID = 'id';
    public const KEY = 'key';
    public const VALUE = 'value';
    public const GROUP = 'group';
    public const TYPE = 'type';
    public const SORT_ORDER = 'sort_order';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    protected $table = self::DATABASE_TABLE;

    protected $fillable = [
        self::KEY,
        self::VALUE,
        self::GROUP,
        self::TYPE,
        self::SORT_ORDER,
    ];

    protected $casts = [
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime',
    ];

    public function newEloquentBuilder($query): SettingQueryBuilder
    {
        return new SettingQueryBuilder($query);
    }
}
