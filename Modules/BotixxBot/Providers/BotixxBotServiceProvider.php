<?php

namespace Modules\BotixxBot\Providers;

use App\Providers\Traits\HasConfig;
use Illuminate\Support\ServiceProvider;

class BotixxBotServiceProvider extends ServiceProvider
{
    use HasConfig;

    protected string $moduleName = 'BotixxBot';

    protected string $moduleNameLower = 'bot_botixx';

    public function boot(): void
    {
        $this->registerConfig();

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
