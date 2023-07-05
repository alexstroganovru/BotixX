<?php

declare(strict_types=1);

namespace App\Services;

final class ModulesService
{
    public static function getModulesSubDirectories(string $subDirName): array
    {
        $modulesPath = config('modules.paths.modules');
        $modulesDirectories = glob($modulesPath.'/*', GLOB_ONLYDIR);
        $basePath = base_path().'/';

        return array_map(
            static fn ($path) => str_replace($basePath, '', $path.'/'.$subDirName),
            $modulesDirectories
        );
    }
}
