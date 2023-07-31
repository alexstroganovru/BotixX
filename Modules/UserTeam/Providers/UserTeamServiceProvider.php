<?php

namespace Modules\UserTeam\Providers;

use App\Providers\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Modules\UserTeam\Entities\Team\Team;

class UserTeamServiceProvider extends ServiceProvider
{
    use HasTranslations;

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

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
