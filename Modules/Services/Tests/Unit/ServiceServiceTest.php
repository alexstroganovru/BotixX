<?php

use Modules\Services\Services\Service\ServiceManager;

uses(Modules\Services\Tests\TestCase::class);

uses()->group('module-services', 'services');

beforeEach(function (): void {
    $this->serviceEntity = createService();

    $this->serviceService = ServiceManager::service($this->serviceEntity);
});
