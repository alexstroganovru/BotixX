<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\User\Database\factories\UserFactory;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'username',

        'name',
        'lastname',
        'middlename',

        'phone',
        'email',
        'telegram_id',

        'password',
    ];

    protected $hidden = [
        'uuid',
        'pivot',
        'password',
        'remember_token',
        'laravel_through_key',
    ];

    protected $casts = [
        'password' => 'hashed',

        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
        'active_at' => 'datetime:d.m.Y H:i',
    ];

    protected $appends = ['fullname', 'slicename', 'displayname'];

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

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
