<?php

declare(strict_types=1);

namespace Modules\User\Entities\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait Names
{
    public function initializeNames(): void
    {
        $this->appends[] = 'fullname';
        $this->appends[] = 'slicename';
        $this->appends[] = 'displayname';
    }

    protected static function bootNames(): void
    {
        static::saving(static function (self $model): void {
            // TODO: An incomprehensible error when appends adds fields to the query when adding
            unset($model->fullname, $model->slicename, $model->displayname);
        });
    }

    protected function fullname(): Attribute
    {
        $names = [
            $this->attributes['name'] ?? null,
            $this->attributes['middlename'] ?? null,
            $this->attributes['lastname'] ?? null,
        ];

        return Attribute::make(get: static fn (): string => ucwords(implode(' ', array_filter($names))));
    }

    protected function slicename(): Attribute
    {
        $names = [
            $this->attributes['name'] ?? null,
            $this->attributes['lastname'] ?? null,
        ];

        $names = collect($names)->filter()->map(static fn ($word): string => mb_substr($word, 0, 1))->toArray();

        return Attribute::make(get: static fn (): string => ucwords(implode('', array_filter($names))));
    }

    protected function displayname(): Attribute
    {
        $names = [
            $this->attributes['name'] ? mb_substr($this->attributes['name'], 0, 1).'.' : null,
            $this->attributes['lastname'] ?? null,
        ];

        return Attribute::make(get: static fn (): string => ucwords(implode(' ', array_filter($names))));
    }
}
