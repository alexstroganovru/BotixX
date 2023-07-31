<?php

namespace Modules\User\Providers;

use App\Providers\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Modules\User\Entities\User\User;

class UserServiceProvider extends ServiceProvider
{
    use HasTranslations;

    protected string $moduleName = 'User';

    protected string $moduleNameLower = 'user';

    public function boot(): void
    {
        Relation::enforceMorphMap([
            User::MORPH_ALIAS => User::class,
        ]);

        $this->registerTranslations();

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
