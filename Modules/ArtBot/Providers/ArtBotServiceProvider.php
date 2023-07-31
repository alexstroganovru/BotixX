<?php

namespace Modules\ArtBot\Providers;

use App\Providers\Traits\HasConfig;
use App\Providers\Traits\HasTranslations;
use Illuminate\Support\ServiceProvider;

class ArtBotServiceProvider extends ServiceProvider
{
    use HasConfig;
    use HasTranslations;

    protected string $moduleName = 'ArtBot';

    protected string $moduleNameLower = 'bot_artbot';

    public function boot(): void
    {
        $this->registerConfig();
        $this->registerTranslations();

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
