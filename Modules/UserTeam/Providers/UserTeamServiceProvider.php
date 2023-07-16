<?php

namespace Modules\UserTeam\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Modules\UserTeam\Entities\Team;

class UserTeamServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'UserTeam';

    protected string $moduleNameLower = 'user_team';

    public function boot(): void
    {
        $this->registerTranslations();

        Relation::enforceMorphMap([
            Team::MORPH_ALIAS => Team::class,
        ]);

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'Resources/lang'));
        }
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
