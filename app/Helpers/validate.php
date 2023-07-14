<?php

if (! function_exists('isModelId')) {
    function isModelId($id, string $modelName = null): bool
    {
        $fieldName = $modelName ? app($modelName)->getKeyName() : null;

        if ($fieldName === 'id') {
            return is_int($id);
        }

        if ($fieldName === 'uuid') {
            return isUuid($id);
        }

        return isUuid($id) || is_int($id);
    }
}
if (! function_exists('isEmail')) {
    function isEmail(?string $email): bool
    {
        return Validator::make(
            ['email' => $email],
            ['email' => 'required|string|email']
        )->passes();
    }
}
if (! function_exists('isPhone')) {
    function isPhone(?string $phone): bool
    {
        return Validator::make(
            ['phone' => $phone],
            ['phone' => 'required|string|phone:RU,mobile']
        )->passes();
    }
}
if (! function_exists('isUuid')) {
    function isUuid($uuid): bool
    {
        return Validator::make(
            ['uuid' => $uuid],
            ['uuid' => 'required|string|uuid']
        )->passes();
    }
}

if (! function_exists('validField')) {
    function validField(string $type, string $validateDate): ?string
    {
        return match ($type) {
            'phone' => validPhone($validateDate),
            'email' => validEmail($validateDate),
            default => null
        };
    }
}
if (! function_exists('validPhone')) {
    function validPhone(string $phone, string $isoCountry = null): string
    {
        ! $isoCountry && $isoCountry = (string) config('user.phoneIsoCountry', 'ru');
        return Propaganistas\LaravelPhone\PhoneNumber::make($phone, mb_strtoupper($isoCountry))->formatE164();
    }
}
if (! function_exists('validEmail')) {
    function validEmail(string $email): string
    {
        return $email;
    }
}
