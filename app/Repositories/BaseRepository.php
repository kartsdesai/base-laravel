<?php

namespace App\Repositories;

use App\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function paginate(array $columns = ['*'], int $perPage = 15)
    {
        return $this->model->paginate($perPage, $columns);
    }

    public function getAll(array $columns = ['*'])
    {
        return $this->model->get($columns);
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function findOrFail($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data): bool
    {
        $model = $this->findOrFail($id);
        return $model->update($data);
    }

    public function delete($id): bool
    {
        return $this->findOrFail($id)->delete();
    }

    public function forceDelete($id): bool
    {
        $model = $this->model->withTrashed()->findOrFail($id);
        return $model->forceDelete();
    }

    public function restore($id): bool
    {
        $model = $this->model->withTrashed()->findOrFail($id);
        return $model->restore();
    }
}
