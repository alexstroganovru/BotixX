<?php

use Illuminate\Support\Facades\Route;
use Modules\Bot\Http\Controllers\BotWebhookController;

Route::prefix('v1/bot')->group(static function (): void {
    Route::group(['prefix' => '{token}/webhook'], static function (): void {
        Route::get('/', [BotWebhookController::class, 'setWebhook'])->name('bot.webhook.set');
        Route::post('/', [BotWebhookController::class, 'webhook'])->name('bot.webhook');
    });
});
