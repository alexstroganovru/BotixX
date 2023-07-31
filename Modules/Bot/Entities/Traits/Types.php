<?php

declare(strict_types=1);

namespace Modules\Bot\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Modules\Bot\Entities\Bot\BotStatus;
use Modules\Bot\Enums\Bot\BotTypeEnum;

/**
 * @method static byType(BotStatus $status)
 * @method static artbot()
 * @method static botixx()
 * @method static default()
 */
trait Types
{
    public function initializeTypes(): void
    {
        $this->fillable[] = 'type';
        $this->casts['type'] = BotTypeEnum::class;
    }

    public function scopeArtbot(Builder $query): Builder
    {
        return $this->scopeByType($query, type: BotTypeEnum::ART_BOT);
    }

    public function scopeBotixx(Builder $query): Builder
    {
        return $this->scopeByType($query, type: BotTypeEnum::BOTIXX);
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $this->scopeByType($query, type: BotTypeEnum::DEFAULT);
    }

    private function scopeByType(Builder $query, BotTypeEnum $type): Builder
    {
        return $query->where('type', $type);
    }
}
