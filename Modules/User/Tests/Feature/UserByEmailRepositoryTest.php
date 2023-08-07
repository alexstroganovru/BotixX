<?php

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\Provider\Email\CreateUserByEmailRequest;
use Modules\User\Data\User\Provider\Email\CreateUserWithDataByEmailRequest;
use Modules\User\Entities\User\User;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('exists user by Email', function (): void {
    $exists = $this->userRepository->existsByEmail($this->userEntity->email);

    expect($exists)->toBe(true, message: 'User byEmail is not exists');
});

it('find user by Email', function (): void {
    $userId = $this->userEntity->getKey();

    $userByEmail = $this->userRepository->findByEmail($this->userEntity->email);

    expect($userByEmail->getKey())->toBe($userId, message: 'User byEmail is not found');
});

it('create new user by Email', function (): void {
    $userRequest = createUserByEmailRequest();

    $userEntity = $this->userRepository->createByEmail($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->email->toBe($userRequest->email, message: 'Email is not the same');
});

it('create new user with data by Email', function (): void {
    $userRequest = createUserWithDataByEmailRequest();

    $userEntity = $this->userRepository->createWithDataByEmail($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->email->toBe($userRequest->email, message: 'Email is not the same');
});

function createUserByEmailRequest(): CreateUserByEmailRequest
{
    return CreateUserByEmailRequest::from(makeUser());
}

function createUserWithDataByEmailRequest(): CreateUserWithDataByEmailRequest
{
    return CreateUserWithDataByEmailRequest::from(makeUserWithData());
}
