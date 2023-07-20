<?php

use Modules\Services\Contracts\Data\CreateServiceLongRequestContract;
use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Data\Service\CreateServiceLongRequest;
use Modules\Services\Data\Service\CreateServiceRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceData;
use Modules\Services\Enums\ServiceProviderEnum;

uses(Modules\Services\Tests\TestCase::class);

uses()->group('module-services', 'repositories');

beforeEach(function (): void {
    $this->serviceEntity = createService();

    $this->serviceRepository = app()->make(ServiceRepositoryContract::class);
});

it('find service byId/byEntity', function (): void {
    $serviceId = $this->serviceEntity->getKey();

    $serviceById = $this->serviceRepository->findById($this->serviceEntity->getKey());
    $serviceByEntity = $this->serviceRepository->findByEntity($this->serviceEntity);

    expect($serviceById->getKey())->toBe($serviceId, message: 'Service byId is not found')
        ->and($serviceByEntity->getKey())->toBe($serviceId, message: 'Service byEntity is not found');
});

it('create new service [SHORT]', function (): void {
    $serviceRequest = createServiceRequest();

    $serviceEntity = $this->serviceRepository->create($serviceRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceRequest->provider, message: 'Provider is not the same');
});

it('create new service [LONG]', function (): void {
    $serviceLongRequest = createServiceLongRequest();

    $serviceEntity = $this->serviceRepository->createLong($serviceLongRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceLongRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceLongRequest->provider, message: 'Provider is not the same');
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
    return ServiceData::factory()->make()->toArray();
}

function createServiceRequest(ServiceProviderEnum $provider = null): CreateServiceRequestContract
{
    return CreateServiceRequest::from(makeService(provider: $provider));
}
function createServiceLongRequest(ServiceProviderEnum $provider = null): CreateServiceLongRequestContract
{
    $data = array_merge(makeService(provider: $provider), makeServiceData());

    return CreateServiceLongRequest::from($data);
}
