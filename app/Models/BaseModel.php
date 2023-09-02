<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

abstract class BaseModel extends Model
{
    use HasRelationships;
    use Uuid;

    protected $guarded = ['uuid'];

    protected $hidden = ['uuid', 'pivot', 'laravel_through_key'];

    protected $casts = [
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];
}
