<?php

namespace Modules\DefaultBot\Providers;

use Illuminate\Support\ServiceProvider;

class DefaultBotServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'DefaultBot';

    protected string $moduleNameLower = 'default_bot';

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
