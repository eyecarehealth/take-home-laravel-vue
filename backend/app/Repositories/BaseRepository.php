<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use App\Repositories\Contracts\IBaseRepository;
use App\UnitOfWork\UnitOfWork;

abstract class BaseRepository implements IBaseRepository
{
    protected Model $model;
    protected UnitOfWork $uow;

    public function __construct(Model $model, UnitOfWork $uow)
    {
        $this->model = $model;
        $this->uow = $uow;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        $instance = $this->model->newInstance();
        $instance->fill($data);

        $this->uow->registerNew($instance);

        return $instance;
    }

    public function update($model, array $data)
    {
        $model->fill($data);
        $this->uow->registerDirty($model);

        return $model;
    }

    public function delete($model): bool
    {
        $this->uow->registerRemoved($model);
        return true;
    }
}
