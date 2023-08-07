<?php

use Illuminate\Support\Facades\Route;
use Modules\Bot\Http\Controllers\BotWebhookController;

Route::prefix('telegram')->group(static function (): void {
    Route::group(['prefix' => '{token}'], static function (): void {
        Route::get('/', [BotWebhookController::class, 'setWebhook'])->name('bot.webhook.set');
        Route::post('/', [BotWebhookController::class, 'webhook'])->name('bot.webhook');
        Route::get('info', [BotWebhookController::class, 'infoWebhook'])->name('bot.webhook.info');
    });
});
