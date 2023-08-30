<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert;

use Modules\Bot\Messages\AbstractAlertMessage;

class ValidationErrorAlert extends AbstractAlertMessage
{
    public array $errors = [];

    public function __construct(
        public string $text = 'bot.error.validation',
    ) {
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function setErrors(array $errors): self
    {
        $this->errors = $errors;

        return $this;
    }

    public function getTextToLanguage(): string
    {
        $text = parent::getTextToLanguage();

        if (! empty($errors = $this->getErrors())) {
            ! empty($text) && $text .= "\r\n"."\r\n";

            foreach ($errors as $fieldErrors) {
                if (is_string($fieldErrors)) {
                    $text .= '- '.__($fieldErrors)."\r\n";
                    continue;
                }

                foreach ($fieldErrors as $error) {
                    $text .= '- '.__($error)."\r\n";
                }
            }
        }

        return $text;
    }
}
