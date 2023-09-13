<?php

use Modules\Bot\Repositories\BotRepository;

return [
    'bots' => [
        'default' => [
            'token' => env('TELEGRAM_DEFAULT_BOT_TOKEN'),
            'webhook_url' => sprintf('%s/telegram/%s', env('APP_URL'), env('TELEGRAM_DEFAULT_BOT_TOKEN')),
        ],
    ],

    'default' => 'default',

    'async_requests' => env('TELEGRAM_ASYNC_REQUESTS', false),

    'http_client_handler' => null,

    'base_bot_url' => null,

    'resolve_command_dependencies' => true,

    'commands' => BotRepository::getCommandList(),
    'callback_commands' => BotRepository::getCallbackCommandList(),
    'command_groups' => BotRepository::getGroupCommandList(),
    'shared_commands' => BotRepository::getSharedCommandList(),

    'admin' => env('TELEGRAM_ADMIN_ID'),
];
