<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;

trait Delete
{
    use SoftDeletes;

    public function initializeDelete(): void
    {
        $this->hidden[] = 'deleted_at';
    }
}
