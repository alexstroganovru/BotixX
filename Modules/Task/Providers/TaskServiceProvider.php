<?php

namespace Modules\Task\Providers;

use App\Providers\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Modules\Task\Entities\Task;

class TaskServiceProvider extends ServiceProvider
{
    use HasTranslations;

    protected string $moduleName = 'Task';

    protected string $moduleNameLower = 'task';

    public function boot(): void
    {
        Relation::enforceMorphMap([
            Task::MORPH_ALIAS => Task::class,
        ]);

        $this->registerTranslations();

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
