<?php

namespace Modules\Bot\Providers;

use App\Providers\Traits\HasConfig;
use App\Providers\Traits\HasTranslations;
use Illuminate\Support\ServiceProvider;

class BotServiceProvider extends ServiceProvider
{
    use HasConfig;
    use HasTranslations;

    protected string $moduleName = 'Bot';

    protected string $moduleNameLower = 'bot';

    public function boot(): void
    {
        $this->registerTranslations();

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(BindServiceProvider::class);
    }
}
