<?php

declare(strict_types=1);

namespace Modules\Bot\Entities\Bot;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Bot\Database\factories\BotDataFactory;

class BotData extends BaseModel
{
    use CreatedAt;
    use HasFactory;
    use HasUser;

    protected $fillable = ['token', 'title', 'description', 'config', 'commands', 'callback_commands'];

    protected $guarded = ['uuid', 'bot_id', 'user_id'];

    protected $hidden = ['bot_id', 'user_id', 'pivot'];

    protected $casts = [
        'config' => 'json',
        'commands' => 'json',
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    protected static function newFactory(): BotDataFactory
    {
        return BotDataFactory::new();
    }
}
