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

    protected function fullname(): Attribute
    {
        $names = [
            $this->attributes['name'] ?? null,
            $this->attributes['patronymic'] ?? null,
            $this->attributes['surname'] ?? null,
        ];

        return Attribute::make(get: static fn (): string => ucwords(implode(' ', array_filter($names))));
    }

    protected function slicename(): Attribute
    {
        $names = [
            $this->attributes['name'] ?? null,
            $this->attributes['surname'] ?? null,
        ];

        $names = collect($names)->filter()->map(static fn ($word): string => mb_substr($word, 0, 1))->toArray();

        return Attribute::make(get: static fn (): string => ucwords(implode('', array_filter($names))));
    }

    protected function displayname(): Attribute
    {
        $names = [
            $this->attributes['name'] ? mb_substr($this->attributes['name'], 0, 1).'.' : null,
            $this->attributes['surname'] ?? null,
        ];

        return Attribute::make(get: static fn (): string => ucwords(implode(' ', array_filter($names))));
    }
}
