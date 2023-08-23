<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model
{
    use Uuid;

    protected $guarded = ['uuid'];

    protected $hidden = ['uuid', 'pivot', 'laravel_through_key', 'deleted_at'];

    protected $casts = [
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];
}
