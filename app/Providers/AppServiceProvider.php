<?php

namespace App\Providers;

use App\ServiceExternals\MidJourney\MidJourneyProvider;
use Carbon\CarbonInterval;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (app()->isLocal()) {
            app()->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            app()->register(TelescopeServiceProvider::class);

            Model::shouldBeStrict();
        } else {
            DB::whenQueryingForLongerThan(
                CarbonInterval::seconds(5), /* TODO: Перенести переменные в config */
                static function (Connection $connection): void {
                    // TODO: NOTY - запрос слишком долго идет к базе
                }
            );

            DB::listen(static function (QueryExecuted $event): void {
                if ($event->time > 100) { /* TODO: Перенести переменные в config */
                    // TODO: NOTY -  длительный запрос к базе;
                    //  $event->time - время запроса
                    //  $event->sql - сам запрос
                    //  $event->bindings - передаваемые данные в запрос
                }
            });

            app(Kernel::class)->whenRequestLifecycleIsLongerThan(
                CarbonInterval::seconds(4), /* TODO: Перенести переменные в config */
                static function (): void {
                    // TODO: NOTY -  долгий ответ
                }
            );
        }

        $this->app->register(MidJourneyProvider::class);
    }
}
