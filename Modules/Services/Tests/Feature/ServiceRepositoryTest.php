<?php

use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Data\Service\AddServiceLogRequest;
use Modules\Services\Data\Service\CreateServiceRequest;
use Modules\Services\Data\Service\CreateServiceWithSettingRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceLog;
use Modules\Services\Entities\ServiceSetting;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Services\Enums\Service\ServiceStatusEnum;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

uses(Modules\Services\Tests\TestCase::class);

uses()->group('module-services', 'repositories', 'testNow');

beforeEach(function (): void {
    $this->serviceEntity = createService();

    $this->serviceRepository = app()->make(ServiceRepositoryContract::class);
});

it('exists service byId/byEntity/byToken', function (): void {
    $existsById = $this->serviceRepository->existsById($this->serviceEntity->getKey());
    $existsByEntity = $this->serviceRepository->existsByEntity($this->serviceEntity);
    $existsByToken = $this->serviceRepository->existsByToken($this->serviceEntity->token);

    expect($existsById)->toBe(true, message: 'Service byId is not exists')
        ->and($existsByEntity)->toBe(true, message: 'Service byEntity is not exists')
        ->and($existsByToken)->toBe(true, message: 'Service byToken is not exists');
})->skip();

it('find service byId/byEntity/byToken', function (): void {
    $serviceId = $this->serviceEntity->getKey();

    $serviceById = $this->serviceRepository->findById($this->serviceEntity->getKey());
    $serviceByEntity = $this->serviceRepository->findByEntity($this->serviceEntity);
    $serviceByToken = $this->serviceRepository->findByToken($this->serviceEntity->token);

    expect($serviceById->getKey())->toBe($serviceId, message: 'Service byId is not found')
        ->and($serviceByEntity->getKey())->toBe($serviceId, message: 'Service byEntity is not found')
        ->and($serviceByToken->getKey())->toBe($serviceId, message: 'Service byToken is not found');
})->skip();

it('create new service', function (): void {
    $serviceRequest = createServiceRequest();

    $serviceEntity = $this->serviceRepository->create($serviceRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceRequest->provider, message: 'Provider is not the same');
})->skip();

it('create new service for team', function (): void {
    $team = createTeamWithParticipant(createUser(), TeamParticipantRoleEnum::OWNER);
    $request = createServiceWithSettingRequest(ServiceProviderEnum::TELEGRAM);

    $service = $this->serviceRepository->createWithSettingForTeam($team, $request);

    $serviceEntity = $team->serviceList()->first();

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->uuid->toBe($service->getKey(), message: 'Token is not the same')
        ->provider->toBe($request->provider, message: 'Provider is not the same');
});

it('create new service with data', function (): void {
    $serviceLongRequest = createServiceWithSettingRequest();

    $serviceEntity = $this->serviceRepository->createWithSetting($serviceLongRequest);

    expect($serviceEntity)->toBeInstanceOf(Service::class)
        ->token->toBe($serviceLongRequest->token, message: 'Token is not the same')
        ->provider->toBe($serviceLongRequest->provider, message: 'Provider is not the same');
})->skip();

it('add a new log to a service', function (): void {
    $serviceLogRequest = addServiceLogRequest();

    $serviceLogEntity = $this->serviceRepository->addLog($this->serviceEntity, $serviceLogRequest);

    expect($serviceLogEntity)->toBeInstanceOf(ServiceLog::class);
})->skip();

it('successfully change all service statuses', function (): void {
    $service = createService();

    $this->serviceRepository->changeStatusToQueue($service);
    expect($service->status)->toBe(ServiceStatusEnum::QUEUE);

    $this->serviceRepository->changeStatusToProcessing($service);
    expect($service->status)->toBe(ServiceStatusEnum::PROCESSING);

    $this->serviceRepository->changeStatusToActive($service);
    expect($service->status)->toBe(ServiceStatusEnum::ACTIVE);

    $this->serviceRepository->changeStatusToPaused($service);
    expect($service->status)->toBe(ServiceStatusEnum::PAUSED);

    $this->serviceRepository->changeStatusToStopped($service);
    expect($service->status)->toBe(ServiceStatusEnum::STOPPED);

    $this->serviceRepository->changeStatusToFailed($service);
    expect($service->status)->toBe(ServiceStatusEnum::FAILED);

    $this->serviceRepository->changeStatusToBlocked($service);
    expect($service->status)->toBe(ServiceStatusEnum::BLOCKED);

    $this->serviceRepository->changeStatusToClosed($service);
    expect($service->status)->toBe(ServiceStatusEnum::CLOSED);
})->skip();

function createService(ServiceProviderEnum $provider = null): Service
{
    return Service::factory()->create(makeService($provider));
}

function makeService(ServiceProviderEnum $provider = null): array
{
    return Service::factory()->make(array_filter(['provider' => $provider]))->toArray();
}

function makeServiceSetting(): array
{
    return ServiceSetting::factory()->make()->toArray();
}

function makeServiceWithSetting(ServiceProviderEnum $provider = null): array
{
    return array_merge(makeService(provider: $provider), makeServiceSetting());
}

function makeServiceLog(): array
{
    return ServiceLog::factory()->make()->toArray();
}

function createServiceRequest(ServiceProviderEnum $provider = null): CreateServiceRequest
{
    return CreateServiceRequest::from(makeService(provider: $provider));
}

function createServiceWithSettingRequest(ServiceProviderEnum $provider = null): CreateServiceWithSettingRequest
{
    return CreateServiceWithSettingRequest::from(makeServiceWithSetting($provider));
}

function addServiceLogRequest(): AddServiceLogRequest
{
    return AddServiceLogRequest::from(makeServiceLog());
}
