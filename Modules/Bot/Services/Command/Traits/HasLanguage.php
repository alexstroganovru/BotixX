<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command\Traits;

use App\Enums\LanguageEnum;

trait HasLanguage
{
    private LanguageEnum $language = LanguageEnum::EN;

    public function getLanguage(): LanguageEnum
    {
        return $this->language;
    }

    public function setLanguage(LanguageEnum $language): self
    {
        $this->language = $language;

        app()->setLocale($language->getSlug());

        return $this;
    }
}
