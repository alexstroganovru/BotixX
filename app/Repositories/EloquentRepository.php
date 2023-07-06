<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repository\EloquentRepositoryContract;
use App\Exceptions\RepositoryException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract readonly class EloquentRepository implements EloquentRepositoryContract
{
    protected Model $model;

    public function __construct()
    {
        $this->makeModel();
    }

    abstract public function model();

    public function makeModel(): Model
    {
        $model = app($this->model());

        ! ($model instanceof Model) && throw new RepositoryException("Class {$this->model()} must be an instance of Model");

        return $this->model = $model->newQuery();
    }

    public function all(array $columns = ['*']): Collection
    {
        return $this->model->get($columns);
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): Collection
    {
        return $this->model->paginate($perPage, $columns);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(array $data, int|string $id, string $attribute = 'id'): Model
    {
        return $this->model->where($attribute, '=', $id)->update($data);
    }

    public function delete(int|string $id): void
    {
        $this->model->destroy($id);
    }

    public function find(int|string $id, array $columns = ['*']): Model
    {
        return $this->model->find($id, $columns);
    }

    public function findBy(int|string|Model $model): Model
    {
    }
}
