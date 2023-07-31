<?php

declare(strict_types=1);

namespace Modules\Bot\Entities\Bot;

use App\Models\BaseModelLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Bot\Database\factories\BotLogFactory;
use Modules\Bot\Enums\Bot\BotLogTypeEnum;

class BotLog extends BaseModelLog
{
    protected $casts = ['type' => BotLogTypeEnum::class, 'data' => 'array'];

    public function model(): BelongsTo
    {
        return $this->belongsTo(Bot::class, 'bot_id');
    }

    protected static function newFactory(): BotLogFactory
    {
        return BotLogFactory::new();
    }
}
