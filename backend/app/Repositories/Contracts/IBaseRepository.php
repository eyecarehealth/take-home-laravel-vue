<?php

namespace App\Repositories\Contracts;


/**
 * @template TModel of \Illuminate\Database\Eloquent\Model
 */
interface IBaseRepository
{
    /**
     * @return TModel[]
     */
    public function all();

    /**
     * @param array $data
     * @return TModel
     */
    public function create(array $data);

    /**
     * @param TModel $model
     * @param array $data
     * @return TModel
     */
    public function update($model, array $data);

    /**
     * @param TModel $model
     * @return bool
     */
    public function delete($model): bool;

    /**
     * @param int $id
     * @return TModel|null
     */
    public function find(int $id);
}
