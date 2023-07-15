<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Models\Traits\BlockedAt;
use App\Models\Traits\CloseAt;
use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Services\Database\factories\ServiceDataFactory;

class ServiceData extends Model
{
    use BlockedAt;
    use CloseAt;
    use HasFactory;
    use SoftDeletes;
    use Uuid;

    protected $fillable = ['data'];

    protected $guarded = ['uuid'];

    protected $hidden = ['uuid', 'service_id', 'data', 'pivot'];

    protected $casts = [
        'data' => 'json',
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function getData(): array
    {
        // TODO: Add change array to Data
        return $this->data;
    }

    protected static function newFactory(): ServiceDataFactory
    {
        return ServiceDataFactory::new();
    }
}
