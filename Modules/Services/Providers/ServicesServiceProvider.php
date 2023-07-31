<?php

namespace Modules\Services\Providers;

use App\Providers\Traits\HasConfig;
use App\Providers\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Modules\Services\Entities\Service;

class ServicesServiceProvider extends ServiceProvider
{
    use HasConfig;
    use HasTranslations;

    protected string $moduleName = 'Services';

    protected string $moduleNameLower = 'service';

    public function boot(): void
    {
        Relation::enforceMorphMap([
            Service::MORPH_ALIAS => Service::class,
        ]);

        $this->registerConfig();
        $this->registerTranslations();

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
