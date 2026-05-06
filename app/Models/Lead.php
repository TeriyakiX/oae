<?php

declare(strict_types=1);

namespace App\Models;

use App\QueryBuilders\Lead\LeadQueryBuilder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Lead extends Model
{
    use HasUuids, SoftDeletes;

    public const DATABASE_TABLE = 'leads';

    public const ID = 'id';
    public const NAME = 'name';
    public const PHONE = 'phone';
    public const EMAIL = 'email';
    public const MESSAGE = 'message';
    public const AGENCY_NAME = 'agency_name';
    public const STATUS = 'status';
    public const IP = 'ip';
    public const USER_AGENT = 'user_agent';
    public const EMAIL_SENT = 'email_sent';
    public const AMO_SENT = 'amo_sent';
    public const PROCESSED_AT = 'processed_at';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';
    public const DELETED_AT = 'deleted_at';

    protected $table = self::DATABASE_TABLE;

    protected $fillable = [
        self::NAME,
        self::PHONE,
        self::EMAIL,
        self::MESSAGE,
        self::AGENCY_NAME,
        self::STATUS,
        self::IP,
        self::USER_AGENT,
        self::EMAIL_SENT,
        self::AMO_SENT,
        self::PROCESSED_AT,
    ];

    protected $casts = [
        self::EMAIL_SENT => 'boolean',
        self::AMO_SENT => 'boolean',
        self::PROCESSED_AT => 'datetime',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime',
        self::DELETED_AT => 'datetime',
    ];

    public function newEloquentBuilder($query): LeadQueryBuilder
    {
        return new LeadQueryBuilder($query);
    }
}
