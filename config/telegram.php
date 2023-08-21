<?php

use Modules\Bot\Repositories\BotRepository;

return [
    'bots' => [],

    'default' => '',

    'async_requests' => env('TELEGRAM_ASYNC_REQUESTS', false),

    'http_client_handler' => null,

    'base_bot_url' => null,

    'resolve_command_dependencies' => true,

    'commands' => BotRepository::getCommandList(),
    'command_groups' => BotRepository::getGroupCommandList(),
    'shared_commands' => BotRepository::getSharedCommandList(),
];
