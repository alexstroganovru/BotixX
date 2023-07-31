<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Enums\LanguageEnum;

trait Language
{
    protected string $languageFieldName = 'language';

    public function getLanguageFieldName(): string
    {
        return $this->languageFieldName;
    }

    public function initializeLanguage(): void
    {
        $this->fillable[] = $this->getLanguageFieldName();
        $this->casts[$this->getLanguageFieldName()] = LanguageEnum::class;
    }
}
