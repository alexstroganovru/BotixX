<?php

namespace App\Providers;

use Illuminate\Database\Grammar;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Fluent;
use Illuminate\Support\ServiceProvider;

final class MigrationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Grammar::macro('typeRaw', fn (Fluent $column) => $column->get('raw_type'));

        Blueprint::macro('customTypedColumn', function (string $type, string $columName) {
            /** @var Blueprint $this */
            return $this->addColumn('raw', $columName, ['raw_type' => $type]);
        });

        $this->addDBALTypes();
    }

    private function addDBALTypes(): void
    {
        $connection = DB::connection();
        if (App::runningInConsole()) {
            $doctrineConnection = $connection->getDoctrineConnection();
            $dbPlatform = $doctrineConnection->createSchemaManager()->getDatabasePlatform();
            foreach (config('database.types_mapping', []) as $dbType => $doctrineType) {
                $dbPlatform->registerDoctrineTypeMapping($dbType, $doctrineType);
                $dbPlatform->registerDoctrineTypeMapping('_'.$dbType, $doctrineType);
            }
        }

        DB::getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('geography', 'string');
        DB::getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('geometry', 'string');
    }
}
