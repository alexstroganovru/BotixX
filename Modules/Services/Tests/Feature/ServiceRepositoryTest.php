<?php

use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Data\Service\AddServiceLogRequest;
use Modules\Services\Data\Service\CreateServiceRequest;
use Modules\Services\Data\Service\CreateServiceWithSettingRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceLog;
use Modules\Services\Entities\ServiceSetting;
use Modules\Services\Enums\Service\ServiceProviderEnum;

uses(Modules\Services\Tests\TestCase::class);

uses()->group('module-services', 'repositories');

beforeEach(function (): void {
    $this->serviceEntity = createService();

    $this->serviceRepository = app()->make(ServiceRepositoryContract::class);
});

it('find service byId/byEntity/byToken', function (): void {
    $serviceId = $this->serviceEntity->getKey();

    $serviceById = $this->serviceRepository->findById($this->serviceEntity->getKey());
    $serviceByEntity = $this->serviceRepository->findByEntity($this->serviceEntity);
    $serviceByToken = $this->serviceRepository->findByToken($this->serviceEntity->token);

    expect($serviceById->getKey())->toBe($serviceId, message: 'Service byId is not found')
        ->and($serviceByEntity->getKey())->toBe($serviceId, message: 'Service byEntity is not found')
        ->and($serviceByToken->getKey())->toBe($serviceId, message: 'Service byToken is not found');
});

it('create new service', function (): void {
    $serviceRequest = createServiceRequest();

    $serviceEntity = $this->serviceRepository->create($serviceRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceRequest->provider, message: 'Provider is not the same');
});

it('create new service with data', function (): void {
    $serviceLongRequest = createServiceWithDataRequest();

    $serviceEntity = $this->serviceRepository->createWithSetting($serviceLongRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceLongRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceLongRequest->provider, message: 'Provider is not the same');
});

it('add a new log to a service', function (): void {
    $serviceLogRequest = addServiceLogRequest();

    $serviceLogEntity = $this->serviceRepository->addLog($this->serviceEntity, $serviceLogRequest);

    expect($serviceLogEntity)->toBeInstanceOf(ServiceLog::class);
});

function createService(ServiceProviderEnum $provider = null): Service
{
    return Service::factory()->create(makeService($provider));
}

function makeService(ServiceProviderEnum $provider = null): array
{
    return Service::factory()->make(array_filter(['provider' => $provider]))->toArray();
}

function makeServiceData(): array
{
    return ServiceSetting::factory()->make()->toArray();
}

function makeServiceWithData(ServiceProviderEnum $provider = null): array
{
    return array_merge(makeService(provider: $provider), makeServiceData());
}

function makeServiceLog(): array
{
    return ServiceLog::factory()->make()->toArray();
}

function createServiceRequest(ServiceProviderEnum $provider = null): CreateServiceRequest
{
    return CreateServiceRequest::from(makeService(provider: $provider));
}

function createServiceWithDataRequest(ServiceProviderEnum $provider = null): CreateServiceWithSettingRequest
{
    return CreateServiceWithSettingRequest::from(makeServiceWithData($provider));
}

function addServiceLogRequest(): AddServiceLogRequest
{
    return AddServiceLogRequest::from(makeServiceLog());
}
