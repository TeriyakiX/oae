<?php

declare(strict_types=1);

namespace App\QueryBuilders\Lead;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Lead
 */
final class LeadQueryBuilder extends Builder
{
    public final function search(?string $search): self
    {
        if (empty($search)) {
            return $this;
        }

        $words = explode(' ', $search);

        return $this->where(function (self $builder) use ($words) {
            foreach ($words as $word) {
                $builder->where(Lead::NAME, 'LIKE', "%$word%")
                    ->orWhere(Lead::PHONE, 'LIKE', "%$word%")
                    ->orWhere(Lead::EMAIL, 'LIKE', "%$word%");
            }
        });
    }

    public final function byStatus(?string $status): self
    {
        if (empty($status)) {
            return $this;
        }

        return $this->where(Lead::STATUS, $status);
    }

    public final function notSentEmail(): self
    {
        return $this->where(Lead::EMAIL_SENT, false);
    }

    public final function orderByCreatedAt(string $direction = 'desc'): self
    {
        return $this->orderBy(Lead::CREATED_AT, $direction);
    }
}
