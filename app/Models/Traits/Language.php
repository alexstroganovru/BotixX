<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Enums\LanguageEnum;

trait Language
{
    public function getLanguageFieldName(): string
    {
        return 'language';
    }

    public function initializeLanguage(): void
    {
        $this->fillable[] = $this->getLanguageFieldName();
        $this->casts[$this->getLanguageFieldName()] = LanguageEnum::class;
    }
}
