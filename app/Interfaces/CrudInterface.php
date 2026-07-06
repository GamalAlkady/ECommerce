<?php

namespace App\Interfaces;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Model;

interface CrudInterface{
    public function getAll();
    public function getById(int $id);

    public function create(array $data,$where=[]);

    /**
     * @param array $data
     * @param Model $model
     * @return Model
     */
    public function update(array $data, Model $model): Model|null;

    /**
     * @param Model $model
     * @return mixed
     */
    public function delete(Model $model);
}
