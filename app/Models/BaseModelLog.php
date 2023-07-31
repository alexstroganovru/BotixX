<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class BaseModelLog extends BaseModel
{
    use CreatedAt;
    use HasFactory;
    use HasUser;

    protected $fillable = ['type', 'data'];

    abstract public function model(): BelongsTo;
}
