<?php

declare(strict_types=1);

namespace App\Contracts\Repository;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface EloquentRepositoryContract
{
    public function all(array $columns = ['*']): Collection;

    public function paginate(int $perPage = 15, array $columns = ['*']): Collection;

    public function create(array $data): Model;

    public function update(array $data, int|string $id): Model;

    public function delete(int|string $id): void;

    public function find(int|string $id, array $columns = ['*']): Model;

    public function findBy(int|string|Model $model): Model;
}
