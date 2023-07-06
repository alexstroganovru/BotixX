<?php

use Illuminate\Support\Facades\Route;
use Modules\Bot\Http\Controllers\BotWebhookController;

Route::prefix('v1/bot')->group(static function (): void {
    Route::group(['prefix' => '{token}'], static function (): void {
        Route::post('webhook', BotWebhookController::class)->name('bot.webhook');
    });
});
