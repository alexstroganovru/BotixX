<?php

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\Provider\Phone\CreateUserByPhoneRequest;
use Modules\User\Data\User\Provider\Phone\CreateUserWithDataByPhoneRequest;
use Modules\User\Entities\User\User;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('exists user by Phone', function (): void {
    $exists = $this->userRepository->existsByPhone($this->userEntity->phone);

    expect($exists)->toBe(true, message: 'User byPhone is not exists');
});

it('find user by Phone', function (): void {
    $userId = $this->userEntity->getKey();

    $userByPhone = $this->userRepository->findByPhone($this->userEntity->phone);

    expect($userByPhone->getKey())->toBe($userId, message: 'User byPhone is not found');
});

it('create new user by Phone', function (): void {
    $userRequest = createUserByPhoneRequest();

    $userEntity = $this->userRepository->createByPhone($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->phone->toBe($userRequest->phone, message: 'Phone is not the same');
});

it('create new user with data by Phone', function (): void {
    $userRequest = createUserWithDataByPhoneRequest();

    $userEntity = $this->userRepository->createWithDataByPhone($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->phone->toBe($userRequest->phone, message: 'Phone is not the same');
});

function createUserByPhoneRequest(): CreateUserByPhoneRequest
{
    return CreateUserByPhoneRequest::from(makeUser());
}

function createUserWithDataByPhoneRequest(): CreateUserWithDataByPhoneRequest
{
    return CreateUserWithDataByPhoneRequest::from(makeUserWithData());
}
