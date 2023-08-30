<?php

declare(strict_types=1);

namespace Modules\ArtBot\Data\Chats;

use Modules\ArtBot\Data\ArtBotData;
use Modules\ArtBot\Enums\Command\ChatsMethodEnum;

final class GetChatRequest extends ArtBotData
{
    public function __construct(
        public string $slug,
        public ?ChatsMethodEnum $method = null,
    ) {
    }

    public static function rules(): array
    {
        return [
            'slug' => ['required', 'regex:/^[a-z0-9]+$/i', 'max:5'],
            'method' => ['nullable', enumRule(ChatsMethodEnum::class)],
        ];
    }

    public static function messages(): array
    {
        return [
            'slug.required' => 'bot.chat.validation.slug.required',
            'slug.regex' => 'bot.chat.validation.slug.regex',
            'slug.max' => 'bot.chat.validation.slug.max',
            'method.in' => 'bot.chat.validation.method.in',
        ];
    }
}
